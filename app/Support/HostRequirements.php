<?php

namespace App\Support;

class HostRequirements
{
    public const PHP_MIN = '8.3.0';

    public const EXTENSIONS = [
        'ctype', 'curl', 'dom', 'fileinfo', 'filter', 'hash', 'iconv', 'intl', 'json', 'libxml', 'mbstring',
        'openssl', 'pcre', 'pdo', 'pdo_mysql', 'session', 'tokenizer', 'xml', 'xmlreader', 'zip',
    ];

    /** @return array<string, bool> */
    public function checks(): array
    {
        $checks = ['PHP '.self::PHP_MIN.' veya üzeri (mevcut '.PHP_VERSION.')' => version_compare(PHP_VERSION, self::PHP_MIN, '>=')];
        foreach (self::EXTENSIONS as $extension) {
            $checks["PHP eklentisi: $extension"] = extension_loaded($extension);
        }

        foreach (['storage', 'storage/framework/cache', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs', 'bootstrap/cache'] as $dir) {
            $checks["Yazılabilir dizin: $dir"] = is_writable(base_path($dir));
        }
        $checks['Üretim CSS/JS (public/build/manifest.json)'] = is_file(public_path('build/manifest.json'));
        $checks['Filament panel dosyaları (public/css/filament)'] = is_dir(public_path('css/filament'));

        return $checks;
    }
}
