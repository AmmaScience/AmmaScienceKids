<?php

namespace App\Models;

use Database\Factories\GalleryCategoryFactory;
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
    ];

    protected static function booted(): void
    {
        static::deleting(function (GalleryCategory $galleryCategory): void {
            $galleryCategory->galleries()->update(['category' => null]);
        });
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }
}
