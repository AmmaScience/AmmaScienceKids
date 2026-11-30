<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gallery_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->timestamps();
        });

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

        foreach ($categories as $category) {
            DB::table('gallery_categories')->insert([
                'name' => $category,
                'slug' => str($category)->slug(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gallery_categories');
    }
};
