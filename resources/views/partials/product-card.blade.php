<article class="product-card">
    <a class="product-image" href="{{ route('products.show', $product->id) }}">
        <img src="{{ $product->image ? asset(ltrim($product->image, '/')) : asset('assets/images/products/perfume-placeholder.svg') }}" alt="{{ $product->name }}">
    </a>
    <div class="product-info">
        <p class="eyebrow">{{ $product->category_name ?? 'FRAGRANCE' }}</p>
        <h3><a href="{{ route('products.show', $product->id) }}">{{ $product->name }}</a></h3>
        <p class="price">Rs. {{ number_format((float)($product->sale_price ?: $product->price),2) }}</p>
        <form method="post" action="{{ route('cart.add',$product->id) }}">@csrf
            <input type="hidden" name="quantity" value="1">
            <button class="text-link" type="submit">ADD TO CART →</button>
        </form>
    </div>
</article>
