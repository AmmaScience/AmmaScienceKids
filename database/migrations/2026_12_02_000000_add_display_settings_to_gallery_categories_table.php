<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gallery_categories', function (Blueprint $table): void {
            $table->string('color', 7)->default('#00c9a7');
            $table->string('text_color', 7)->default('#006b58');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
        });

        $settings = [
            ['Adventure', 1, '#00c9a7', '#004f43'],
            ['Assessment', 2, '#ff9583', '#7a2116'],
            ['Life Skill', 3, '#ffb703', '#624500'],
            ['Playlab', 4, '#c7bcff', '#401158'],
            ['Kids Journalism', 5, '#b5efe3', '#005246'],
            ['Competition', 6, '#ffb3bc', '#6b0000'],
            ['Fun Science Fair', 7, '#ffe08a', '#634800'],
            ['Eksperimen', 8, '#00c9a7', '#004f43'],
            ['Event Festival', 9, '#c7bcff', '#401158'],
            ['Family Learning', 10, '#b5efe3', '#005246'],
            ['Lainnya', 11, '#ff9583', '#7a2116'],
            ['Roadshow', 12, '#ffb3bc', '#6b0000'],
            ['Science Craft', 13, '#ffe08a', '#634800'],
            ['Science Festival', 14, '#c7bcff', '#401158'],
            ['Social Service', 15, '#b5efe3', '#005246'],
            ['Workshop', 16, '#ff9583', '#7a2116'],
        ];

        foreach ($settings as [$name, $sortOrder, $color, $textColor]) {
            DB::table('gallery_categories')
                ->where('name', $name)
                ->update([
                    'color' => $color,
                    'text_color' => $textColor,
                    'sort_order' => $sortOrder,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('gallery_categories', function (Blueprint $table): void {
            $table->dropColumn(['color', 'text_color', 'sort_order', 'is_active']);
        });
    }
};
