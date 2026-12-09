<?php

namespace App\Filament\Forms;

use Closure;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class SafeImageUpload extends FileUpload
{
    public function getValidationRules(): array
    {
        return [
            'bail',
            'array',
            static function (string $attribute, array $files, Closure $fail): void {
                foreach ($files as $file) {
                    if (! is_string($file) && ! $file instanceof TemporaryUploadedFile) {
                        $fail('Geçersiz görsel verisi.');

                        return;
                    }
                }
            },
            ...parent::getValidationRules(),
        ];
    }
}
