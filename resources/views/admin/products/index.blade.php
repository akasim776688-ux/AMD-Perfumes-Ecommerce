@extends('admin.layout')
@section('title','Products')
@section('heading','Products')
@section('content')
<div class="admin-card"><p><a class="admin-button" href="{{ route('admin.products.create') }}">+ Add product</a></p>
<div style="overflow:auto"><table class="admin-table"><thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead><tbody>
@forelse($products as $p)<tr>
<td>@if($p->image)<img class="thumb" src="{{ asset(ltrim($p->image,'/')) }}" alt="">@endif</td>
<td>{{ $p->name }}</td><td>{{ $p->category_name ?? '—' }}</td><td>Rs. {{ number_format($p->price,2) }}</td><td>{{ $p->stock }}</td><td>{{ $p->status }}</td>
<td><a href="{{ route('admin.products.edit',$p->id) }}">Edit</a>
<form class="inline" method="post" action="{{ route('admin.products.destroy',$p->id) }}" onsubmit="return confirm('Deactivate this product?')">@csrf @method('DELETE')<button type="submit">Deactivate</button></form></td>
</tr>@empty<tr><td colspan="7">No products found.</td></tr>@endforelse
</tbody></table></div>{{ $products->links() }}</div>
@endsection
