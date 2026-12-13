
@extends('admin.layout')

@section('title', 'Order details')
@section('heading', 'Order '.$order->order_number)

@section('content')

<div class="admin-card">
    <h2>Customer details</h2>

    <p><strong>Name:</strong> {{ $order->full_name }}</p>
    <p><strong>Phone:</strong> {{ $order->phone }}</p>
    <p><strong>Address:</strong> {{ $order->address }}, {{ $order->city }}</p>
    <p><strong>Payment:</strong> {{ $order->payment_method }} / {{ $order->payment_status }}</p>

    <h2>Items</h2>

    <div style="overflow:auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Unit price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>Rs. {{ number_format($item->product_price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rs. {{ number_format($item->product_price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <h3>Order total: Rs. {{ number_format($order->total, 2) }}</h3>
</div>

<div class="admin-card">
    <h2>Update order</h2>

    <form method="post" action="{{ route('admin.orders.update', $order->id) }}">
        @csrf

        <label>Order status</label>

        @if($role === 'subadmin')
            <select name="order_status" required>
                @foreach(['Pending', 'Delivered'] as $s)
                    <option value="{{ $s }}" @selected($order->order_status === $s)>
                        {{ $s }}
                    </option>
                @endforeach
            </select>

            @if($order->order_status === 'Cancelled')
                <p class="error">Cancelled orders cannot be updated by a subadmin.</p>
            @endif
        @else
            <select name="order_status" required>
                @foreach(['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered', 'Cancelled'] as $s)
                    <option value="{{ $s }}" @selected($order->order_status === $s)>
                        {{ $s }}
                    </option>
                @endforeach
            </select>

            <label>Payment status</label>

            <select name="payment_status" required>
                @foreach(['Pending', 'Paid', 'Failed', 'Refunded'] as $s)
                    <option value="{{ $s }}" @selected($order->payment_status === $s)>
                        {{ $s }}
                    </option>
                @endforeach
            </select>
        @endif

        <button type="submit" @if($role === 'subadmin' && $order->order_status === 'Cancelled') disabled @endif>
            Save status
        </button>
    </form>
</div>

@endsection
