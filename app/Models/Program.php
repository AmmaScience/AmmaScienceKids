<?php

namespace App\Models;

use Database\Factories\ProgramFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    /** @use HasFactory<ProgramFactory> */
    use HasFactory;

    /**
     * Daftar kategori program resmi Amma Science Kids.
     *
     * @var list<string>
     */
    public const CATEGORIES = [
        'Mosqhooling',
        'Ekstrakulikuler Sekolah',
        'Event',
        'Pemetaan Potensi Anak',
        'Permainan Di Rumah',
        'Konsultasi Pola Asuh',
        'Science Fair',
    ];

    /**
     * Opsi kategori untuk select form & filter.
     *
     * @return array<string, string>
     */
    public static function categoryOptions(): array
    {
        return array_combine(self::CATEGORIES, self::CATEGORIES);
    }

    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'price',
        'target_age',
        'start_date',
        'end_date',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }
        public function isPurchasable(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->end_date && $this->end_date->copy()->endOfDay()->isPast()) {
            return false;
        }

        return true;
    }
}
