<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $selectedCategory = $request->query('kategori', 'Semua');
        $categories = GalleryCategory::query()
            ->where('is_active', true)
            ->ordered()
            ->get();
        $categoryMap = $categories->keyBy('name');

        $query = Gallery::query()->with('galleryCategory');

        if ($selectedCategory && $selectedCategory !== 'Semua') {
            $query->where(function ($query) use ($selectedCategory): void {
                $query->whereHas('galleryCategory', fn ($categoryQuery) => $categoryQuery->where('name', $selectedCategory))
                    ->orWhere('category', $selectedCategory);
            });
        }

        $query->latest();

        $perPage = 6;
        $galleries = $query->paginate($perPage);

        // JSON response untuk fitur "Muat Lebih Banyak"
        if ($request->expectsJson() || $request->wantsJson()) {
            $formattedItems = [];

            foreach ($galleries as $item) {
                $category = $item->galleryCategory ?? $categoryMap->get($item->category);
                $formattedItems[] = [
                    'id' => $item->id,
                    'title' => $item->title,
                    'category' => $category?->name ?? $item->category ?? 'Kegiatan',
                    'color' => $category?->color ?? '#5ffbd6',
                    'text_color' => $category?->text_color ?? '#002019',
                    'image' => $item->image ? asset('storage/'.$item->image) : asset('img/Kids1.png'),
                    'description' => $item->description ?? '',
                ];
            }

            return response()->json([
                'items' => $formattedItems,
                'has_more' => $galleries->hasMorePages(),
                'current_page' => $galleries->currentPage(),
                'last_page' => $galleries->lastPage(),
                'total' => $galleries->total(),
            ]);
        }

        return view('Galeri', [
            'galleries' => $galleries,
            'categories' => $categories,
            'categoryMap' => $categoryMap,
            'selectedCategory' => $selectedCategory,
            'hasMore' => $galleries->hasMorePages(),
        ]);
    }
}
