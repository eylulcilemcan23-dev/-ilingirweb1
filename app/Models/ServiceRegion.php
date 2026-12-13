<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ServiceRegion extends Model
{
    protected $fillable = ['province', 'district', 'neighborhood', 'position', 'is_active', 'is_demo', 'slug', 'has_page', 'page_text'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'is_demo' => 'boolean', 'has_page' => 'boolean'];
    }

    #[Scope]
    protected function visibleOnSite(Builder $query): void
    {
        $query->where('is_active', true)
            ->when(! config('site.demo'), fn (Builder $query) => $query->where('is_demo', false))
            ->orderBy('position')->orderBy('id');
    }

    protected static function booted(): void
    {
        static::saving(function (ServiceRegion $region): void {
            if (blank($region->slug)) {
                $base = Str::slug((string) $region->district) ?: 'bolge';
                $slug = $base;
                for ($i = 2; static::query()->where('slug', $slug)->whereKeyNot($region->getKey())->exists(); $i++) {
                    $slug = $base.'-'.$i;
                }
                $region->slug = $slug;
            }
        });
    }

    /** Yayında ilçe sayfası varsa adresi. */
    public function pageUrl(): ?string
    {
        return $this->has_page && $this->slug ? route('site.district', $this->slug) : null;
    }
}
