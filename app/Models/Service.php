<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['slug', 'title', 'summary', 'description', 'icon', 'position', 'is_published', 'is_demo', 'image', 'price', 'seo_title', 'seo_description', 'seo_image'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'is_demo' => 'boolean'];
    }

    #[Scope]
    protected function visibleOnSite(Builder $query): void
    {
        $query->where('is_published', true)
            ->when(! config('site.demo'), fn (Builder $query) => $query->where('is_demo', false))
            ->orderBy('position')->orderBy('id');
    }
}
