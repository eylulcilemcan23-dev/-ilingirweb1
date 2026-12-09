<?php

namespace App\Services;

use App\Enums\FinanceKind;
use App\Enums\PaymentMethod;
use App\Models\FinanceEntry;
use App\Models\ServiceRequest;
use Carbon\CarbonImmutable;

class FinanceReport
{
    public function summary(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $totals = ['income' => 0, 'expense' => 0];
        $methods = array_fill_keys(array_column(PaymentMethod::cases(), 'value'), 0);
        $buckets = [];
        $mode = match (true) {
            $to->lte($from->addDays(13)) => 'day',
            $to->lte($from->addDays(62)) => 'week',
            $to->lte($from->addDays(366)) => 'month',
            default => 'year',
        };

        $rows = FinanceEntry::booked()->whereBetween('occurred_on', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('occurred_on, kind, payment_method, SUM(amount_minor) AS total')
            ->groupBy('occurred_on', 'kind', 'payment_method')->orderBy('occurred_on')->get();

        foreach ($rows as $row) {
            $amount = (int) $row->total;
            $kind = $row->kind->value;
            $totals[$kind] += $amount;
            if ($row->kind === FinanceKind::Income && $row->payment_method) {
                $methods[$row->payment_method->value] += $amount;
            }

            $start = match ($mode) {
                'year' => $row->occurred_on->startOfYear(),
                'month' => $row->occurred_on->startOfMonth(),
                'week' => $row->occurred_on->startOfWeek(CarbonImmutable::MONDAY),
                default => $row->occurred_on,
            };
            $label = ($mode === 'week' ? $start->max($from) : $start)->format(match ($mode) {
                'year' => 'Y',
                'month' => 'm.Y',
                default => 'd.m',
            });
            $buckets[$label] ??= ['income' => 0, 'expense' => 0];
            $buckets[$label][$kind] += $amount;
        }

        $pending = ServiceRequest::pendingCollection();

        return [
            'totals' => $totals,
            'net' => $totals['income'] - $totals['expense'],
            'methods' => $methods,
            'buckets' => $buckets,
            'peak' => max([1, ...array_column($buckets, 'income'), ...array_column($buckets, 'expense')]),
            'pendingTotal' => (int) (clone $pending)->sum('amount_minor'),
            'pendingCount' => (clone $pending)->count(),
            'pendingRecent' => $pending->orderByDesc('id')->limit(5)->get(['id', 'number', 'service_title', 'amount_minor']),
        ];
    }
}
