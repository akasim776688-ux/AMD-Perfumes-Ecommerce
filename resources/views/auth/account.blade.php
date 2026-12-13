@extends('layouts.store')
@section('title','My account | AMD Perfumes')
@section('content')
<main class="content"><h1>Welcome, {{ session('user_name') }}</h1><h2>Your orders</h2>
<table><thead><tr><th>Order</th><th>Total</th><th>Status</th><th>Date</th></tr></thead><tbody>
@forelse($orders as $order)<tr><td>{{ $order->order_number }}</td><td>Rs. {{ number_format($order->total,2) }}</td><td>{{ $order->order_status }}</td><td>{{ $order->created_at }}</td></tr>
@empty<tr><td colspan="4">You have not placed any orders yet.</td></tr>@endforelse
</tbody></table></main>
@endsection
