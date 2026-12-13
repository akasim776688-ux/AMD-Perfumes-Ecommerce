@extends('layouts.store')
@section('title','Checkout | AMD Perfumes')
@section('content')
<main class="page-main">
    <section class="page-heading">
        <p class="eyebrow">ALMOST YOURS</p>
        <h1>CHECKOUT</h1>
        <p>Enter your delivery details to complete your order.</p>
    </section>

    <section class="checkout-layout">
        @if($items->isEmpty())
            <div class="empty-state checkout-empty">
                <p class="eyebrow">YOUR BAG IS EMPTY</p>
                <h2>There is nothing to checkout yet.</h2>
                <a class="btn" href="{{ route('shop') }}">EXPLORE THE COLLECTION</a>
            </div>
        @else
            <form class="contact-form checkout-form" method="post" action="{{ route('checkout.place') }}">
                @csrf
                <div class="checkout-form-heading">
                    <p class="eyebrow">STEP 01</p>
                    <h2>DELIVERY DETAILS</h2>
                    <p>Where should we send your AMD fragrance?</p>
                </div>

                <label for="full_name">FULL NAME</label>
                <input id="full_name" name="full_name" type="text" placeholder="Enter your full name" value="{{ old('full_name',session('user_name')) }}" maxlength="150" autocomplete="name" required>

                <div class="checkout-field-grid">
                    <div>
                        <label for="email">EMAIL ADDRESS <span>(OPTIONAL)</span></label>
                        <input id="email" name="email" type="email" placeholder="you@example.com" value="{{ old('email') }}" autocomplete="email">
                    </div>
                    <div>
                        <label for="phone">PHONE NUMBER</label>
                        <input id="phone" name="phone" type="tel" placeholder="03XX XXXXXXX" value="{{ old('phone') }}" maxlength="30" autocomplete="tel" required>
                    </div>
                </div>

                <div class="checkout-field-grid">
                    <div>
                        <label for="city">CITY</label>
                        <input id="city" name="city" type="text" placeholder="Your city" value="{{ old('city') }}" maxlength="100" autocomplete="address-level2" required>
                    </div>
                    <div>
                        <label for="payment_method">PAYMENT METHOD</label>
                        <input id="payment_method" type="text" value="Cash on Delivery" readonly>
                    </div>
                </div>

                <label for="address">COMPLETE DELIVERY ADDRESS</label>
                <textarea id="address" name="address" rows="4" placeholder="House number, street, area and any delivery directions" maxlength="2000" autocomplete="street-address" required>{{ old('address') }}</textarea>

                <div class="checkout-cod-note">
                    <span class="checkout-cod-icon">✓</span>
                    <div><strong>Cash on Delivery</strong><small>Pay when your order reaches your doorstep.</small></div>
                </div>

                <button class="btn checkout-submit" type="submit">PLACE ORDER · Rs. {{ number_format($subtotal+$shipping,2) }}</button>
                <a class="checkout-back-link" href="{{ route('cart.index') }}">← RETURN TO SHOPPING BAG</a>
            </form>

            <aside class="contact-card checkout-summary" id="checkout-summary">
                <p class="eyebrow">YOUR SELECTION</p>
                <h2>ORDER SUMMARY</h2>

                <div class="checkout-items">
                    @foreach($items as $item)
                        <div class="checkout-item">
                            <div class="checkout-item-image">
                                <img src="{{ $item->image ? asset(ltrim($item->image,'/')) : asset('assets/images/products/perfume-placeholder.svg') }}" alt="{{ $item->name }}">
                                <span>{{ $item->quantity }}</span>
                            </div>
                            <div class="checkout-item-info">
                                <strong>{{ $item->name }}</strong>
                                <small>{{ $item->gender ?? 'Fragrance' }}@if(!empty($item->size)) · {{ $item->size }}@endif</small>
                            </div>
                            <strong class="checkout-item-price">Rs. {{ number_format($item->line_total,2) }}</strong>
                        </div>
                    @endforeach
                </div>

                <div class="checkout-totals">
                    <p>Subtotal <strong>Rs. {{ number_format($subtotal,2) }}</strong></p>
                    <p>Shipping <strong>{{ $shipping > 0 ? 'Rs. '.number_format($shipping,2) : 'FREE' }}</strong></p>
                    <div class="checkout-grand-total"><span>TOTAL</span><strong>Rs. {{ number_format($subtotal+$shipping,2) }}</strong></div>
                </div>
                <div class="checkout-summary-foot">
                    <span>✓</span>
                    <p>Thank you for choosing AMD Perfumes. Your order will be confirmed by our team.</p>
                </div>
            </aside>
        @endif
    </section>
</main>
@endsection
