<?php

namespace Database\Seeders;

use App\Models\GalleryCategory;
use Illuminate\Database\Seeder;

class GalleryCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Adventure',
            'Assessment',
            'Competition',
            'Eksperimen',
            'Event Festival',
            'Fun Science Fair',
            'Family Learning',
            'Kids Journalism',
            'Life Skill',
            'Lainnya',
            'Playlab',
            'Roadshow',
            'Science Craft',
            'Science Festival',
            'Social Service',
            'Workshop',
        ];

        foreach ($categories as $name) {
            GalleryCategory::firstOrCreate(
                ['slug' => str($name)->slug()],
                ['name' => $name],
            );
        }
    }
}
