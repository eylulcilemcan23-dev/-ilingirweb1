<?php

namespace App\Support;

use App\Filament\Forms\SafeImageUpload;
use App\Models\SiteSetting;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SiteImage
{
    private const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    private const MAX_KB = 2048;

    public static function field(string $name, string $label): FileUpload
    {
        return SafeImageUpload::make($name)->label($label)
            ->image()->acceptedFileTypes(array_keys(self::TYPES))->maxSize(self::MAX_KB)
            ->rules(['dimensions:max_width=4096,max_height=4096'])
            ->disk('local')->directory('site-media')->visibility('private')->preventFilePathTampering()
            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file) => Str::uuid().'.'.self::TYPES[$file->getMimeType()]);
    }

    public static function settingField(string $name, string $label): FileUpload
    {
        return self::field($name, $label)
            ->preventFilePathTampering(allowFilePathUsing: fn (string $file, SiteSetting $record) => data_get($record->data, $name) === $file);
    }

    public static function url(?string $path): ?string
    {
        if (! $path || ! str_starts_with($path, 'site-media/')) {
            return null;
        }

        return route('site.media', ['image' => basename($path)]);
    }

    public static function show(string $image): StreamedResponse
    {
        $path = 'site-media/'.$image;
        $disk = Storage::disk('local');
        abort_unless($disk->exists($path) && $disk->size($path) <= self::MAX_KB * 1024, 404);

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($disk->path($path));
        abort_unless(isset(self::TYPES[$mime]) && self::TYPES[$mime] === pathinfo($path, PATHINFO_EXTENSION), 404);

        return $disk->response($path, $image, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; sandbox",
            'Cache-Control' => 'public, max-age=604800, immutable',
        ]);
    }
}
