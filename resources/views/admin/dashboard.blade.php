
@extends('admin.layout')

@section('title', 'Admin dashboard')
@section('heading', 'Dashboard')

@section('content')

@if($role === 'superadmin')
    <div class="stat-grid">
        <div class="stat">Products<strong>{{ $stats['products'] }}</strong></div>
        <div class="stat">Orders<strong>{{ $stats['orders'] }}</strong></div>
        <div class="stat">Pending orders<strong>{{ $stats['pending'] }}</strong></div>
        <div class="stat">Customers<strong>{{ $stats['customers'] }}</strong></div>
        <div class="stat">Sales total<strong>Rs. {{ number_format($stats['revenue'], 2) }}</strong></div>
    </div>
@else
    <div class="stat-grid">
        <div class="stat">Total orders<strong>{{ $stats['orders'] }}</strong></div>
        <div class="stat">Pending orders<strong>{{ $stats['pending'] }}</strong></div>
    </div>
@endif

<div class="admin-card">
    <h2>Recent orders</h2>

    <div style="overflow:auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $o)
                    <tr>
                        <td>{{ $o->order_number }}</td>
                        <td>{{ $o->full_name }}</td>
                        <td>Rs. {{ number_format($o->total, 2) }}</td>
                        <td>{{ $o->order_status }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $o->id) }}">
                                View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
