<?php

namespace App\Filament\Support;

use App\Support\SiteImage;
use Filament\AvatarProviders\Contracts\AvatarProvider;
use Illuminate\Database\Eloquent\Model;

class LocalAvatarProvider implements AvatarProvider
{
    public function get(Model $record): string
    {
        return SiteImage::url($record->getAttribute('avatar')) ?? asset('images/admin-avatar.png');
    }
}
