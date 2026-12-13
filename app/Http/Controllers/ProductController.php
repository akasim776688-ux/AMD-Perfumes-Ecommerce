<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $banner = DB::table('banners')
            ->where('status', 1)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->first();

        $sectionRows = DB::table('homepage_sections')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->keyBy('section_name');

        $bestVisible = !isset($sectionRows['best_sellers']) || (int) $sectionRows['best_sellers']->is_visible === 1;
        $newVisible = !isset($sectionRows['new_arrivals']) || (int) $sectionRows['new_arrivals']->is_visible === 1;
        $collectionsVisible = !isset($sectionRows['collections']) || (int) $sectionRows['collections']->is_visible === 1;

        $products = DB::table('products as p')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->where('p.status', 'active')
            ->where('p.is_featured', 1)
            ->orderByDesc('p.created_at')
            ->select('p.*', 'c.name as category_name')
            ->limit(8)->get();

        if ($products->isEmpty()) {
            $products = DB::table('products as p')
                ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
                ->where('p.status', 'active')
                ->orderByDesc('p.created_at')
                ->select('p.*', 'c.name as category_name')
                ->limit(8)->get();
        }

        $newProducts = DB::table('products as p')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->where('p.status', 'active')
            ->where('p.is_new', 1)
            ->orderByDesc('p.created_at')
            ->select('p.*', 'c.name as category_name')
            ->limit(4)->get();

        $collections = DB::table('categories')
            ->where('status', 1)
            ->orderBy('name')->get();

        $announcement = DB::table('site_settings')
            ->where('setting_key', 'announcement')->value('setting_value');

        return view('home', compact(
            'banner', 'sectionRows', 'bestVisible', 'newVisible',
            'collectionsVisible', 'products', 'newProducts',
            'collections', 'announcement'
        ));
    }

    public function shop()
    {
        $q = trim((string) request('q', ''));
        $category = (int) request('category', 0);

        $categories = DB::table('categories')
            ->where('status', 1)->orderBy('name')->get();

        $query = DB::table('products as p')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->where('p.status', 'active')
            ->select('p.*', 'c.name as category_name');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('p.name', 'like', "%{$q}%")
                    ->orWhere('p.description', 'like', "%{$q}%");
            });
        }
        if ($category > 0) {
            $query->where('p.category_id', $category);
        }

        $products = $query->orderByDesc('p.created_at')->paginate(12)->withQueryString();
        $announcement = DB::table('site_settings')
            ->where('setting_key', 'announcement')->value('setting_value');

        return view('products.index', compact('products', 'categories', 'q', 'category', 'announcement'));
    }

    public function show($id)
    {
        $product = DB::table('products as p')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->where('p.id', $id)
            ->where('p.status', 'active')
            ->select('p.*', 'c.name as category_name')
            ->first();

        abort_if(!$product, 404);

        $announcement = DB::table('site_settings')
            ->where('setting_key', 'announcement')->value('setting_value');

        return view('products.show', compact('product', 'announcement'));
    }
}
