<?php

namespace App\Models;

use Database\Factories\GalleryCategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GalleryCategory extends Model
{
    /** @use HasFactory<GalleryCategoryFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'color',
        'text_color',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (GalleryCategory $galleryCategory): void {
            if ($galleryCategory->sort_order === null) {
                $galleryCategory->sort_order = (int) static::query()->max('sort_order') + 1;
            }
        });

        static::deleting(function (GalleryCategory $galleryCategory): void {
            $galleryCategory->galleries()->update(['category' => null]);
        });
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }
}
