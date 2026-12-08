<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ServiceRegion extends Model
{
    protected $fillable = ['province', 'district', 'neighborhood', 'position', 'is_active', 'is_demo'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'is_demo' => 'boolean'];
    }

    #[Scope]
    protected function visibleOnSite(Builder $query): void
    {
        $query->where('is_active', true)
            ->when(! config('site.demo'), fn (Builder $query) => $query->where('is_demo', false))
            ->orderBy('position')->orderBy('id');
    }
}
