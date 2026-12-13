<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $items = collect();
        if ($cart) {
            $items = DB::table('products')->whereIn('id', array_map('intval',array_keys($cart)))->where('status','active')->get()
                ->map(function($p) use ($cart) {
                    $p->quantity=(int)$cart[$p->id];
                    $p->unit_price=(float)($p->sale_price ?: $p->price);
                    $p->line_total=$p->quantity*$p->unit_price;
                    return $p;
                });
        }
        $subtotal=$items->sum('line_total');
        $feeValue=DB::table('site_settings')->where('setting_key','shipping_fee')->value('setting_value');
        $shipping=$feeValue === null ? 250 : (float)$feeValue;
        $announcement=DB::table('site_settings')->where('setting_key','announcement')->value('setting_value');
        return view('checkout.index', compact('items','subtotal','shipping','announcement'));
    }

    public function place(Request $request)
    {
        $data=$request->validate([
            'full_name'=>'required|string|max:150',
            'phone'=>'required|string|max:30',
            'email'=>'nullable|email|max:150',
            'city'=>'required|string|max:100',
            'address'=>'required|string|max:2000',
        ]);
        $cart=$request->session()->get('cart', []);
        if (!$cart) return redirect()->route('cart.index')->with('error','Your cart is empty.');

        try {
            $orderNumber='AMD-'.date('ymd').'-'.Str::upper(Str::random(6));
            $orderId=DB::transaction(function() use ($cart,$data,$request,$orderNumber) {
                $ids=array_map('intval',array_keys($cart));
                $products=DB::table('products')->whereIn('id',$ids)->lockForUpdate()->get()->keyBy('id');
                $subtotal=0; $lines=[];
                foreach($cart as $id=>$quantity) {
                    $id=(int)$id; $quantity=(int)$quantity;
                    $p=$products->get($id);
                    if(!$p || $p->status!=='active') throw new RuntimeException('A product in your cart is unavailable.');
                    if($quantity<1 || $quantity>(int)$p->stock) throw new RuntimeException('Insufficient stock for '.$p->name.'. Please update your cart.');
                    $price=(float)($p->sale_price ?: $p->price);
                    $subtotal += $price*$quantity;
                    $lines[]=['product'=>$p,'quantity'=>$quantity,'price'=>$price];
                }
                $feeValue=DB::table('site_settings')->where('setting_key','shipping_fee')->value('setting_value');
                $shipping=$feeValue===null?250:(float)$feeValue;
                $id=DB::table('orders')->insertGetId([
                    'user_id'=>$request->session()->get('user_id'),
                    'order_number'=>$orderNumber,'subtotal'=>$subtotal,'shipping'=>$shipping,'total'=>$subtotal+$shipping,
                    'payment_method'=>'Cash on Delivery','payment_status'=>'Pending','order_status'=>'Pending',
                    'full_name'=>$data['full_name'],'phone'=>$data['phone'],'address'=>$data['address'],'city'=>$data['city'],
                    'created_at'=>now()
                ]);
                foreach($lines as $line) {
                    $p=$line['product']; $qty=$line['quantity'];
                    DB::table('order_items')->insert([
                        'order_id'=>$id,'product_id'=>$p->id,'product_name'=>$p->name,
                        'product_price'=>$line['price'],'quantity'=>$qty
                    ]);
                    DB::table('products')->where('id',$p->id)->decrement('stock',$qty);
                }
                return $id;
            });
            $request->session()->forget('cart');
            return redirect()->route('checkout.success', ['number'=>$orderNumber]);
        } catch (Throwable $e) {
            report($e);
            return back()->withInput()->with('error',$e instanceof RuntimeException ? $e->getMessage() : 'We could not place your order. Please try again.');
        }
    }

    public function success(string $number)
    {
        $order=DB::table('orders')->where('order_number',$number)->first();
        abort_if(!$order,404);
        $announcement=DB::table('site_settings')->where('setting_key','announcement')->value('setting_value');
        return view('checkout.success',compact('order','announcement'));
    }
}
