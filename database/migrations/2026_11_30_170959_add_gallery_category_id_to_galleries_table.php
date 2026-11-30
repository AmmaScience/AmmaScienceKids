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
        Schema::table('galleries', function (Blueprint $table) {
            $table->foreignId('gallery_category_id')
                ->nullable()
                ->after('category')
                ->constrained('gallery_categories')
                ->nullOnDelete();
        });

        $categories = DB::table('gallery_categories')->get(['id', 'name']);

        foreach ($categories as $category) {
            DB::table('galleries')
                ->where('category', $category->name)
                ->update(['gallery_category_id' => $category->id]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('gallery_category_id');
        });
    }
};
