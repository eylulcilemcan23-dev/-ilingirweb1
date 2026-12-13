<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Customer\Pages\ManageCustomers;
use App\Filament\Resources\Customer\Pages\ViewCustomer;
use App\Models\Customer;
use App\Services\CustomerEraser;
use App\Services\ServiceIntake;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static ?string $slug = 'musteriler';

    protected static ?string $modelLabel = 'Müşteri';

    protected static ?string $pluralModelLabel = 'Müşteriler';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?int $navigationSort = -1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Ad soyad')->required()->maxLength(120),
            TextInput::make('phone')->label('Telefon')->tel()->required()->maxLength(32)
                ->mutateStateForValidationUsing(fn ($state) => ServiceIntake::normalizePhone($state))
                ->dehydrateStateUsing(fn ($state) => ServiceIntake::normalizePhone($state))
                ->regex('/^\+[1-9][0-9]{7,14}$/D')->unique(ignoreRecord: true),
            TextInput::make('district')->label('İlçe')->required()->maxLength(100),
            Textarea::make('address')->label('Açık adres')->required()->maxLength(1000)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Ad soyad')->searchable()->wrap(),
            TextColumn::make('phone')->label('Telefon')->searchable(),
            TextColumn::make('district')->label('İlçe')->searchable()->toggleable(),
            TextColumn::make('service_requests_count')->label('Toplam işlem')->counts('serviceRequests')->sortable(),
        ])->defaultSort('id', 'desc')->recordActions([
            ViewAction::make()->label('Geçmişi Gör'),
            EditAction::make()->using(function (Customer $record, array $data): Customer {
                try {
                    $record->update($data);
                } catch (UniqueConstraintViolationException) {
                    throw ValidationException::withMessages(['phone' => 'Bu telefon numarası başka bir müşteri kaydına ait.']);
                }

                return $record;
            }),
            DeleteAction::make()->label('Sil')
                ->hidden(fn (Customer $record): bool => $record->name === CustomerEraser::PLACEHOLDER)
                ->modalHeading('Müşteriyi sil')
                ->modalDescription('Müşteri ve servis talepleri silinir. Tahsilatı finansa işlenmiş müşterilerde finans kayıtları korunur; ad, telefon ve adres bilgileri silinerek "Silinmiş müşteri" olarak bırakılır. Bu işlem geri alınamaz.')
                ->modalSubmitActionLabel('Evet, sil')
                ->using(fn (Customer $record): bool => (bool) app(CustomerEraser::class)->erase($record))
                ->successNotificationTitle('Müşteri silindi'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCustomers::route('/'),
            'view' => ViewCustomer::route('/{record}'),
        ];
    }
}
