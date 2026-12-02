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
            ['Adventure', '#00c9a7', '#004f43'],
            ['Assessment', '#ff9583', '#7a2116'],
            ['Life Skill', '#ffb703', '#624500'],
            ['Playlab', '#c7bcff', '#401158'],
            ['Kids Journalism', '#b5efe3', '#005246'],
            ['Competition', '#ffb3bc', '#6b0000'],
            ['Fun Science Fair', '#ffe08a', '#634800'],
            ['Eksperimen', '#00c9a7', '#004f43'],
            ['Event Festival', '#c7bcff', '#401158'],
            ['Family Learning', '#b5efe3', '#005246'],
            ['Lainnya', '#ff9583', '#7a2116'],
            ['Roadshow', '#ffb3bc', '#6b0000'],
            ['Science Craft', '#ffe08a', '#634800'],
            ['Science Festival', '#c7bcff', '#401158'],
            ['Social Service', '#b5efe3', '#005246'],
            ['Workshop', '#ff9583', '#7a2116'],
        ];

        foreach ($categories as $index => [$name, $color, $textColor]) {
            GalleryCategory::firstOrCreate(
                ['slug' => str($name)->slug()],
                [
                    'name' => $name,
                    'color' => $color,
                    'text_color' => $textColor,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );
        }
    }
}
