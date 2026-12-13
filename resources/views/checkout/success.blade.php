@extends('layouts.store')
@section('title','Order confirmed | AMD Perfumes')
@section('content')
<main class="content" style="text-align:center;padding:90px 20px">
<p class="eyebrow">THANK YOU FOR SHOPPING WITH AMD</p><h1>Your order has been placed!</h1>
<p>Order number: <strong>{{ $order->order_number }}</strong></p>
<p>Total: <strong>Rs. {{ number_format($order->total,2) }}</strong></p>
<p>Payment: Cash on Delivery · Order status: {{ $order->order_status }}</p>
<a class="button" href="{{ route('shop') }}">CONTINUE SHOPPING</a>
</main>
@endsection
