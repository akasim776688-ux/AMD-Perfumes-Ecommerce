@extends('layouts.store')
@section('title', $product->name.' | AMD Perfumes')
@section('content')
<main class="content"><div class="product-detail">
<img src="{{ $product->image ? asset(ltrim($product->image,'/')) : asset('assets/images/products/perfume-placeholder.svg') }}" alt="{{ $product->name }}">
<div><p class="eyebrow">{{ $product->category_name ?? 'FRAGRANCE' }}</p><h1>{{ $product->name }}</h1>
<h3>Rs. {{ number_format((float)($product->sale_price ?: $product->price),2) }}</h3>
<p>{{ $product->description }}</p><p><strong>Size:</strong> {{ $product->size ?? 'N/A' }}</p>
<p><strong>For:</strong> {{ $product->gender ?? 'Unisex' }}</p>
<p><strong>Stock:</strong> {{ $product->stock }}</p>
@if($product->stock>0)<form method="post" action="{{ route('cart.add',$product->id) }}">@csrf
<label>Quantity</label><input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1" style="width:90px">
<button class="button" type="submit">ADD TO CART</button></form>
@else<p>Currently out of stock.</p>@endif
<a class="text-link" href="{{ route('shop') }}">← BACK TO SHOP</a></div></div></main>
@endsection
