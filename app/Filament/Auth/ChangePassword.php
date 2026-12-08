<?php

namespace App\Filament\Auth;

use Closure;
use Filament\Auth\Pages\EditProfile;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class ChangePassword extends EditProfile
{
    protected static ?string $title = 'Parola Değiştir';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            $this->getPasswordFormComponent()
                ->required()
                ->rule(Password::min(15))
                ->rule(fn () => function (string $attribute, mixed $value, Closure $fail): void {
                    if (! is_string($value) || strlen($value) > 72 || str_contains($value, "\0")) {
                        $fail('Parola en fazla 72 bayt olabilir ve NUL karakteri içeremez.');
                    }
                }),
            $this->getPasswordConfirmationFormComponent(),
            $this->getCurrentPasswordFormComponent(),
        ]);
    }
}
