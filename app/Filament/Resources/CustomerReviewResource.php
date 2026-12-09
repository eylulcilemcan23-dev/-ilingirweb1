<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerReview\Pages\ManageCustomerReview;
use App\Models\CustomerReview;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CustomerReviewResource extends Resource
{
    protected static ?string $model = CustomerReview::class;

    protected static ?string $slug = 'yorumlar';

    protected static ?string $modelLabel = 'Müşteri Yorumu';

    protected static ?string $pluralModelLabel = 'Müşteri Yorumları';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('display_name')->label('Yayınlanacak ad')->required()->maxLength(100),
            Textarea::make('body')->label('Gerçek müşteri yorumu')->required()->maxLength(3000)->columnSpanFull(),
            Toggle::make('is_published')->label('Onayla ve yayınla')->helperText('Yalnızca yayın izni alınmış gerçek yorumları onaylayın.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('display_name')->label('Ad')->searchable(),
            TextColumn::make('body')->label('Yorum')->limit(60)->wrap(),
            IconColumn::make('is_published')->label('Yayında')->boolean(),
            TextColumn::make('updated_at')->label('Güncellendi')->dateTime('d.m.Y H:i')->sortable(),
        ])->defaultSort('updated_at', 'desc')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageCustomerReview::route('/')];
    }
}
