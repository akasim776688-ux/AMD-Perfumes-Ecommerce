<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $items = collect();
        if ($cart) {
            $ids = array_map('intval', array_keys($cart));
            $items = DB::table('products')->whereIn('id', $ids)->where('status', 'active')->get()
                ->map(function ($p) use ($cart) {
                    $p->quantity = min((int)$cart[$p->id], (int)$p->stock);
                    $p->unit_price = (float)($p->sale_price ?: $p->price);
                    $p->line_total = $p->quantity * $p->unit_price;
                    return $p;
                });
        }
        $subtotal = $items->sum('line_total');
        $announcement = DB::table('site_settings')->where('setting_key','announcement')->value('setting_value');
        return view('cart.index', compact('items','subtotal','announcement'));
    }

    public function add(Request $request, int $id)
    {
        $product = DB::table('products')->where('id',$id)->where('status','active')->first();
        abort_if(!$product, 404);
        $qty = max(1, (int)$request->input('quantity', 1));
        if ($product->stock < 1) return back()->with('error', 'This product is currently out of stock.');
        $cart = $request->session()->get('cart', []);
        $cart[$id] = min((int)($cart[$id] ?? 0) + $qty, (int)$product->stock);
        $request->session()->put('cart', $cart);
        return back()->with('success', 'Product added to your cart.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:999']);
        $product = DB::table('products')->where('id',$id)->where('status','active')->first();
        $cart = $request->session()->get('cart', []);
        if (!$product || $product->stock < 1) unset($cart[$id]);
        else $cart[$id] = min((int)$request->quantity, (int)$product->stock);
        $request->session()->put('cart', $cart);
        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request, int $id)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$id]);
        $request->session()->put('cart', $cart);
        return back()->with('success', 'Product removed from cart.');
    }
}
