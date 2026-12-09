<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ServiceStatus: string implements HasColor, HasLabel
{
    case New = 'new';
    case Accepted = 'accepted';
    case EnRoute = 'en_route';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return match ($this) {
            self::New => 'Yeni',
            self::Accepted => 'Kabul edildi',
            self::EnRoute => 'Yolda',
            self::InProgress => 'İşlem devam ediyor',
            self::Completed => 'Tamamlandı',
            self::Cancelled => 'İptal edildi',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::New => 'warning',
            self::Accepted, self::EnRoute, self::InProgress => 'info',
            self::Completed => 'success',
            self::Cancelled => 'danger',
        };
    }

    public function next(): array
    {
        return match ($this) {
            self::New => [self::Accepted, self::Cancelled],
            self::Accepted => [self::EnRoute, self::InProgress, self::Cancelled],
            self::EnRoute => [self::InProgress, self::Cancelled],
            self::InProgress => [self::Completed, self::Cancelled],
            self::Completed, self::Cancelled => [],
        };
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $status) => [$status->value => $status->getLabel()])->all();
    }
}
