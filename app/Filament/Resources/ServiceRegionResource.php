<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceRegion\Pages\ManageServiceRegion;
use App\Models\ServiceRegion;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServiceRegionResource extends Resource
{
    protected static ?string $model = ServiceRegion::class;

    protected static ?string $slug = 'bolgeler';

    protected static ?string $modelLabel = 'Hizmet Bölgesi';

    protected static ?string $pluralModelLabel = 'Hizmet Bölgeleri';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('province')->label('İl')->required()->maxLength(100),
            TextInput::make('district')->label('İlçe')->required()->maxLength(100),
            TextInput::make('neighborhood')->label('Mahalle')->maxLength(100),
            TextInput::make('position')->label('Sıra')->integer()->minValue(0)->maxValue(65535)->default(0)->required(),
            Toggle::make('is_active')->label('Aktif')->default(true),
            Toggle::make('is_demo')->label('Demo bölgesi'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('province')->label('İl')->searchable(),
            TextColumn::make('district')->label('İlçe')->searchable(),
            TextColumn::make('neighborhood')->label('Mahalle')->searchable()->wrap(),
            IconColumn::make('is_active')->label('Aktif')->boolean(),
            TextColumn::make('position')->label('Sıra')->sortable(),
        ])->defaultSort('position', 'asc')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageServiceRegion::route('/')];
    }
}
