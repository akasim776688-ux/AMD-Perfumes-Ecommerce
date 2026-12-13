@extends('admin.layout')
@section('title','Orders')
@section('heading','Orders')
@section('content')
<div class="admin-card"><div style="overflow:auto"><table class="admin-table"><thead><tr><th>Order</th><th>Customer</th><th>Phone</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th></th></tr></thead><tbody>
@forelse($orders as $o)<tr><td>{{ $o->order_number }}</td><td>{{ $o->full_name }}</td><td>{{ $o->phone }}</td><td>Rs. {{ number_format($o->total,2) }}</td><td>{{ $o->payment_status }}</td><td>{{ $o->order_status }}</td><td>{{ $o->created_at }}</td><td><a href="{{ route('admin.orders.show',$o->id) }}">View</a></td></tr>
@empty<tr><td colspan="8">No orders received yet.</td></tr>@endforelse
</tbody></table></div>{{ $orders->links() }}</div>
@endsection
