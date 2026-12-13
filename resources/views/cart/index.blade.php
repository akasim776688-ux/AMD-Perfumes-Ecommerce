@extends('layouts.store')
@section('title','Shopping Bag | AMD Perfumes')
@section('content')
<main class="page-main">
    <section class="page-heading">
        <p class="eyebrow">YOUR SELECTION</p>
        <h1>SHOPPING BAG</h1>
        <p>Review your fragrance selection before checkout.</p>
    </section>

    <section class="cart-section">
        @if($items->isEmpty())
            <div class="empty-state">
                <p class="eyebrow">YOUR BAG IS WAITING</p>
                <h2>Your shopping bag is empty</h2>
                <p>Discover a fragrance that feels unmistakably yours.</p>
                <a class="btn" href="{{ route('shop') }}">CONTINUE SHOPPING</a>
            </div>
        @else
            <div class="cart-head">
                <span>PRODUCT</span><span>PRICE</span><span>QUANTITY</span><span>SUBTOTAL</span><span></span>
            </div>

            @foreach($items as $item)
                <article class="cart-row">
                    <div class="cart-product">
                        <a href="{{ route('products.show',$item->id) }}">
                            <img src="{{ $item->image ? asset(ltrim($item->image,'/')) : asset('assets/images/products/perfume-placeholder.svg') }}" alt="{{ $item->name }}">
                        </a>
                        <div>
                            <a class="cart-product-name" href="{{ route('products.show',$item->id) }}">{{ $item->name }}</a>
                            <small>{{ $item->gender ?? 'Fragrance' }}@if(!empty($item->size)) · {{ $item->size }}@endif</small>
                            @if((int)$item->stock < 1)<small class="cart-stock-warning">Currently unavailable</small>@endif
                        </div>
                    </div>

                    <div class="cart-price">Rs. {{ number_format($item->unit_price,2) }}</div>

                    <form class="cart-quantity-form" method="post" action="{{ route('cart.update',$item->id) }}">
                        @csrf
                        <label class="sr-only" for="quantity-{{ $item->id }}">Quantity for {{ $item->name }}</label>
                        <input id="quantity-{{ $item->id }}" type="number" name="quantity" min="1" max="{{ max(1,(int)$item->stock) }}" value="{{ $item->quantity }}" required>
                        <button type="submit" class="cart-update">UPDATE</button>
                    </form>

                    <strong class="cart-line-total">Rs. {{ number_format($item->line_total,2) }}</strong>

                    <form method="post" action="{{ route('cart.remove',$item->id) }}">
                        @csrf
                        <button type="submit" class="remove-btn" aria-label="Remove {{ $item->name }}">REMOVE</button>
                    </form>
                </article>
            @endforeach

            <div class="cart-summary">
                <div class="cart-continue">
                    <a class="text-link" href="{{ route('shop') }}">← CONTINUE SHOPPING</a>
                    <p>Shipping and delivery details are calculated at checkout.</p>
                </div>
                <div class="cart-total-card">
                    <p>SUBTOTAL <strong>Rs. {{ number_format($subtotal,2) }}</strong></p>
                    <small>Shipping is calculated at checkout.</small>
                    <a class="btn" href="{{ route('checkout.index') }}">PROCEED TO CHECKOUT <span>→</span></a>
                    <small class="cart-secure-note">Secure checkout · Cash on delivery</small>
                </div>
            </div>
        @endif
    </section>
</main>
@endsection
