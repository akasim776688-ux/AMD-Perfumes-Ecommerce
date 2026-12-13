<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    private function guard(Request $request)
    {
        if (!$request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        if ($request->session()->get('admin_role') !== 'superadmin') {
            abort(403, 'You are not authorized to manage products.');
        }

        return null;
    }

    public function index(Request $request)
    {
        if ($r = $this->guard($request)) return $r;

        $products = DB::table('products as p')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->select('p.*', 'c.name as category_name')
            ->orderByDesc('p.id')
            ->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    public function create(Request $request)
    {
        if ($r = $this->guard($request)) return $r;

        $categories = DB::table('categories')
            ->where('status', 1)
            ->orderBy('name')
            ->get();

        return view('admin.products.form', [
            'product' => null,
            'categories' => $categories
        ]);
    }

    public function store(Request $request)
    {
        if ($r = $this->guard($request)) return $r;

        $data = $request->validate([
            'name' => 'required|string|max:180',
            'category_id' => 'nullable|integer|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lte:price',
            'sku' => 'nullable|string|max:80',
            'size' => 'nullable|string|max:50',
            'gender' => 'nullable|string|max:50',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:4096',
            'is_featured' => 'nullable|boolean',
            'is_new' => 'nullable|boolean',
            'status' => 'required|in:active,inactive'
        ]);

        $image = $this->saveImage($request);
        $slug = Str::slug($data['name']) . '-' . Str::lower(Str::random(5));

        DB::table('products')->insert([
            'category_id' => $data['category_id'] ?? null,
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'sale_price' => $data['sale_price'] ?? null,
            'sku' => $data['sku'] ?? null,
            'size' => $data['size'] ?? null,
            'gender' => $data['gender'] ?? null,
            'stock' => $data['stock'],
            'image' => $image,
            'is_featured' => $request->boolean('is_featured'),
            'is_new' => $request->boolean('is_new'),
            'status' => $data['status'],
            'created_at' => now()
        ]);

        return redirect()->route('admin.products')->with('success', 'Product created.');
    }

    public function edit(Request $request, int $id)
    {
        if ($r = $this->guard($request)) return $r;

        $product = DB::table('products')->where('id', $id)->first();
        abort_if(!$product, 404);

        $categories = DB::table('categories')
            ->where('status', 1)
            ->orderBy('name')
            ->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, int $id)
    {
        if ($r = $this->guard($request)) return $r;

        $data = $request->validate([
            'name' => 'required|string|max:180',
            'category_id' => 'nullable|integer|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lte:price',
            'sku' => 'nullable|string|max:80',
            'size' => 'nullable|string|max:50',
            'gender' => 'nullable|string|max:50',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:4096',
            'is_featured' => 'nullable|boolean',
            'is_new' => 'nullable|boolean',
            'status' => 'required|in:active,inactive'
        ]);

        $image = $this->saveImage($request);

        $update = [
            'category_id' => $data['category_id'] ?? null,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'sale_price' => $data['sale_price'] ?? null,
            'sku' => $data['sku'] ?? null,
            'size' => $data['size'] ?? null,
            'gender' => $data['gender'] ?? null,
            'stock' => $data['stock'],
            'is_featured' => $request->boolean('is_featured'),
            'is_new' => $request->boolean('is_new'),
            'status' => $data['status']
        ];

        if ($image) {
            $update['image'] = $image;
        }

        DB::table('products')->where('id', $id)->update($update);

        return redirect()->route('admin.products')->with('success', 'Product updated.');
    }

    public function destroy(Request $request, int $id)
    {
        if ($r = $this->guard($request)) return $r;

        DB::table('products')->where('id', $id)->update([
            'status' => 'inactive'
        ]);

        return back()->with('success', 'Product deactivated (existing orders are preserved).');
    }

    private function saveImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $dir = public_path('assets/uploads/products');

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = Str::random(24) . '.' . $request->file('image')->extension();
        $request->file('image')->move($dir, $name);

        return 'assets/uploads/products/' . $name;
    }
}
