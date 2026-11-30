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
            'Fun Science Fair',
            'Kids Journalism',
            'Life Skill',
            'Playlab',
            'Science Craft',
            'Social Service',
        ];

        foreach ($categories as $name) {
            GalleryCategory::firstOrCreate(
                ['slug' => str($name)->slug()],
                ['name' => $name],
            );
        }
    }
}
