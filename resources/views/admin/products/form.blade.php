@extends('admin.layout')
@section('title', $product ? 'Edit product' : 'Add product')
@section('heading', $product ? 'Edit product' : 'Add product')
@section('content')
<div class="admin-card">
<form method="post" enctype="multipart/form-data" action="{{ $product ? route('admin.products.update',$product->id) : route('admin.products.store') }}">
@csrf @if($product) @method('PUT') @endif
<label>Product name</label><input name="name" required value="{{ old('name',$product->name ?? '') }}">
<label>Category</label><select name="category_id"><option value="">No category</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected((string)old('category_id',$product->category_id ?? '')===(string)$c->id)>{{ $c->name }}</option>@endforeach</select>
<label>Description</label><textarea name="description" rows="4">{{ old('description',$product->description ?? '') }}</textarea>
<label>Price</label><input type="number" step="0.01" min="0" name="price" required value="{{ old('price',$product->price ?? '') }}">
<label>Sale price (optional)</label><input type="number" step="0.01" min="0" name="sale_price" value="{{ old('sale_price',$product->sale_price ?? '') }}">
<label>SKU</label><input name="sku" value="{{ old('sku',$product->sku ?? '') }}">
<label>Size</label><input name="size" value="{{ old('size',$product->size ?? '') }}">
<label>Gender</label><input name="gender" value="{{ old('gender',$product->gender ?? '') }}">
<label>Stock</label><input type="number" min="0" name="stock" required value="{{ old('stock',$product->stock ?? 0) }}">
<label>Product image</label><input type="file" name="image" accept="image/*">
@if(!empty($product?->image))<img class="thumb" src="{{ asset(ltrim($product->image,'/')) }}" alt="">@endif
<label><input style="display:inline;width:auto" type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$product->is_featured ?? 0))> Featured</label>
<label><input style="display:inline;width:auto" type="checkbox" name="is_new" value="1" @checked(old('is_new',$product->is_new ?? 0))> New arrival</label>
<label>Status</label><select name="status"><option value="active" @selected(old('status',$product->status ?? 'active')==='active')>Active</option><option value="inactive" @selected(old('status',$product->status ?? '')==='inactive')>Inactive</option></select>
<button type="submit">Save product</button> <a href="{{ route('admin.products') }}">Cancel</a>
</form></div>
@endsection
