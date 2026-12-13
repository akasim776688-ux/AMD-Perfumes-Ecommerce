@extends('layouts.store')
@section('title', 'Shop | AMD Perfumes')
@section('content')
<section class="page-intro">
    <p class="eyebrow">THE COLLECTION</p>
    <h1>Shop fragrances</h1>
    <p>Explore the AMD fragrance collection.</p>
</section>
<main class="section">
    <form method="get" action="{{ route('shop') }}" style="max-width:520px;margin-bottom:30px">
        <input name="q" value="{{ $q }}" placeholder="Search fragrances">
        <select name="category">
            <option value="0">All categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected($category === (int) $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button class="button">SEARCH</button>
    </form>
    @if($products->count())
        <div class="product-grid">
            @foreach($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
        <div style="margin-top:30px">{{ $products->links() }}</div>
    @else
        <div class="empty">No matching products found.</div>
    @endif
</main>
@endsection
