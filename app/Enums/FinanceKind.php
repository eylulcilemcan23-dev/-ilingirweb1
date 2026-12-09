<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum FinanceKind: string implements HasColor, HasLabel
{
    case Income = 'income';
    case Expense = 'expense';

    public function getLabel(): string
    {
        return match ($this) {
            self::Income => 'Gelir',
            self::Expense => 'Gider',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Income => 'success',
            self::Expense => 'danger',
        };
    }

    public function categories(): array
    {
        return match ($this) {
            self::Income => ['labor' => 'İşçilik', 'sales' => 'Ürün satışı', 'other_income' => 'Diğer gelir'],
            self::Expense => [
                'fuel' => 'Yakıt', 'materials' => 'Malzeme ve kilit', 'advertising' => 'Reklam',
                'vehicle' => 'Araç', 'other_expense' => 'Diğer gider',
            ],
        };
    }
}
