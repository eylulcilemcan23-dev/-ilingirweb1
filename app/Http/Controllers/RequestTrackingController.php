<?php

namespace App\Http\Controllers;

use App\Enums\ServiceStatus;
use App\Models\ServiceRequest;
use App\Services\ServiceIntake;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Müşterinin talep durumunu takip kodu (talep numarasının son 6 karakteri) ve telefonuyla görmesi. */
class RequestTrackingController extends Controller
{
    public const CODE_LENGTH = 6;

    public static function code(string $number): string
    {
        return strtoupper(substr($number, -self::CODE_LENGTH));
    }

    public function show(): Response
    {
        return response()->view('site.tracking', ['result' => null])->header('Cache-Control', 'private, no-store');
    }

    public function lookup(Request $request): Response
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40'],
            'phone' => ['required', 'string', 'max:32'],
        ], [], ['code' => 'takip kodu', 'phone' => 'telefon']);

        $code = strtoupper(preg_replace('/[^0-9A-Za-z]/', '', $data['code']));
        $phone = ServiceIntake::normalizePhone($data['phone']);
        $found = null;

        if ($phone && strlen($code) >= self::CODE_LENGTH) {
            $found = ServiceRequest::query()->where('phone', $phone)->latest('id')->limit(50)->get()
                ->first(fn (ServiceRequest $r) => strtoupper($r->number) === $code || self::code($r->number) === $code);
        }

        return response()->view('site.tracking', [
            'result' => $found ? [
                'code' => self::code($found->number),
                'service' => $found->service_title,
                'district' => $found->district,
                'created' => $found->created_at->format('d.m.Y H:i'),
                'status' => $found->status,
                'events' => $found->events()->orderBy('id')->get()
                    ->map(fn ($e) => ['label' => ($e->status instanceof ServiceStatus ? $e->status : ServiceStatus::from($e->status))->getLabel(), 'at' => $e->created_at->format('d.m.Y H:i')])->all(),
            ] : false,
            'old' => ['code' => $data['code']],
        ])->header('Cache-Control', 'private, no-store');
    }
}
