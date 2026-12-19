<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Service\Pages\ManageService;
use App\Models\Service;
use App\Support\SiteImage;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $slug = 'hizmetler';

    protected static ?string $modelLabel = 'Hizmet';

    protected static ?string $pluralModelLabel = 'Hizmetler';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Başlık')->required()->maxLength(255),
            TextInput::make('slug')->label('URL adı')->required()->maxLength(160)->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D')->unique(ignoreRecord: true),
            TextInput::make('summary')->label('Kısa açıklama')->required()->maxLength(255),
            Textarea::make('description')->label('Açıklama')->required()->maxLength(8000)->columnSpanFull(),
            SiteImage::field('image', 'Hizmet görseli')->helperText('Hizmet kartında görünen fotoğraf. Boş bırakılırsa varsayılan görsel kullanılır.'),
            TextInput::make('price')->label('Fiyat bilgisi')->maxLength(100),
            Select::make('icon')->label('Simge')->options(['door' => 'Kapı', 'lock' => 'Kilit', 'key' => 'Anahtar', 'car' => 'Araç', 'clock' => 'Saat'])->default('lock')->required(),
            TextInput::make('position')->label('Sıra')->integer()->minValue(0)->maxValue(65535)->default(0)->required(),
            Toggle::make('is_published')->label('Aktif ve yayında'),
            Toggle::make('is_demo')->label('Demo içerik'),
            Section::make('Arama motoru ve paylaşım')->schema([
                TextInput::make('seo_title')->label('SEO başlığı')->maxLength(100),
                TextInput::make('seo_description')->label('Meta açıklaması')->maxLength(200),
                SiteImage::field('seo_image', 'Paylaşım görseli'),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Hizmet')->searchable()->wrap(),
            IconColumn::make('is_published')->label('Aktif')->boolean(),
            IconColumn::make('is_demo')->label('Demo')->boolean()->toggleable(),
            TextColumn::make('position')->label('Sıra')->sortable(),
        ])->defaultSort('position', 'asc')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageService::route('/')];
    }
}
