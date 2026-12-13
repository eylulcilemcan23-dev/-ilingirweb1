<?php

namespace App\Filament\Auth;

use App\Support\SiteImage;
use Closure;
use Filament\Auth\Pages\EditProfile;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class ChangePassword extends EditProfile
{
    protected static ?string $title = 'Hesap Güvenliği';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            SiteImage::field('avatar', 'Profil fotoğrafı')
                ->avatar()->imageEditor()->circleCropper()
                ->preventFilePathTampering(allowFilePathUsing: fn (string $file): bool => auth()->user()?->avatar === $file)
                ->helperText('Sağ üstte görünen yuvarlak resim. JPG, PNG veya WEBP, en fazla 2 MB.'),
            $this->getPasswordFormComponent()
                ->rule(Password::min(12))->helperText('En az 12 karakter. Harf, rakam ve sembol karıştırın.')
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
