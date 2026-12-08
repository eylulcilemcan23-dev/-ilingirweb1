<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreateAdmin extends Command
{
    protected $signature = 'cilingirweb:admin-olustur';

    protected $description = 'Yeni bir yönetici hesabı oluşturur';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Yönetici oluşturmak için etkileşimli bir terminal kullanın.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Yönetici adı'));
        $email = Str::lower(trim((string) $this->ask('E-posta adresi')));
        $password = $this->secret('Parola (en az 15 karakter)', fallback: false);
        $confirmation = $this->secret('Parolayı doğrulayın', fallback: false);

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:15', 'max:72', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        if (strlen($password) > 72 || str_contains($password, "\0")) {
            $this->error('Parola en fazla 72 bayt olabilir ve boş karakter (NUL) içeremez.');

            return self::FAILURE;
        }

        $user = new User($validator->safe()->only(['name', 'email', 'password']));
        $user->is_admin = true;

        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            $this->error('Bu e-posta adresiyle bir hesap zaten var.');

            return self::FAILURE;
        }

        $this->info('Yönetici hesabı oluşturuldu.');

        return self::SUCCESS;
    }
}
