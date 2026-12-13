<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class AdminController extends Controller
{
    /**
     * Verify the logged-in administrator using the database.
     */
    private function guard(Request $request)
    {
        $adminId = $request->session()->get('admin_id');

        if (!$adminId) {
            return redirect()->route('admin.login');
        }

        $admin = DB::table('admins')
            ->where('id', $adminId)
            ->first();

        if (!$admin || (int) $admin->is_active !== 1) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->with('error', 'Your administrator account is inactive or unavailable.');
        }

        if (!in_array($admin->role, ['superadmin', 'subadmin'], true)) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->with('error', 'Invalid administrator role.');
        }

        // Refresh session information from the database.
        $request->session()->put([
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
            'admin_role' => $admin->role,
        ]);

        return null;
    }

    /**
     * Display administrator login page.
     */
    public function loginForm()
    {
        return view('admin.login');
    }

    /**
     * Authenticate administrator.
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'login_as' => 'required|in:superadmin,subadmin',
        ]);

        $admin = DB::table('admins')
            ->where('email', $data['email'])
            ->first();

        if (!$admin || !Hash::check($data['password'], $admin->password)) {
            return back()
                ->withInput($request->only('email', 'login_as'))
                ->with('error', 'Incorrect email or password.');
        }

        if ((int) $admin->is_active !== 1) {
            return back()
                ->withInput($request->only('email', 'login_as'))
                ->with('error', 'Your account is deactivated. Contact the Superadmin.');
        }

        $role = $admin->role;

        if (!in_array($role, ['superadmin', 'subadmin'], true)) {
            return back()
                ->with('error', 'This administrator account has an invalid role.');
        }

        if ($role !== $data['login_as']) {
            return back()
                ->withInput($request->only('email', 'login_as'))
                ->with('error', 'This account does not have permission to access the selected panel.');
        }

        // Prevent session fixation.
        $request->session()->regenerate();

        $request->session()->put([
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
            'admin_role' => $role,
        ]);

        return redirect()->route('admin.dashboard');
    }

    /**
     * Logout administrator.
     */
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Administrator dashboard.
     */
    public function dashboard(Request $request)
    {
        if ($response = $this->guard($request)) {
            return $response;
        }

        $role = $request->session()->get('admin_role');

        $orders = DB::table('orders')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        if ($role === 'superadmin') {
            $stats = [
                'products' => DB::table('products')->count(),
                'orders' => DB::table('orders')->count(),
                'pending' => DB::table('orders')
                    ->where('order_status', 'Pending')
                    ->count(),
                'customers' => DB::table('users')->count(),
                'revenue' => DB::table('orders')
                    ->where('order_status', '!=', 'Cancelled')
                    ->sum('total'),
            ];
        } elseif ($role === 'subadmin') {
            $stats = [
                'orders' => DB::table('orders')->count(),
                'pending' => DB::table('orders')
                    ->where('order_status', 'Pending')
                    ->count(),
            ];
        } else {
            abort(403, 'Unauthorized access.');
        }

        return view('admin.dashboard', compact('stats', 'orders', 'role'));
    }

    /**
     * Display all orders.
     */
    public function orders(Request $request)
    {
        if ($response = $this->guard($request)) {
            return $response;
        }

        $orders = DB::table('orders')
            ->orderByDesc('id')
            ->paginate(20);

        return view('admin.orders', compact('orders'));
    }

    /**
     * Display individual order.
     */
    public function order(Request $request, int $id)
    {
        if ($response = $this->guard($request)) {
            return $response;
        }

        $order = DB::table('orders')
            ->where('id', $id)
            ->first();

        abort_if(!$order, 404);

        $items = DB::table('order_items')
            ->where('order_id', $id)
            ->get();

        $role = $request->session()->get('admin_role');

        return view('admin.order', compact('order', 'items', 'role'));
    }

    /**
     * Update order status and payment status.
     */
    public function updateOrder(Request $request, int $id)
    {
        if ($response = $this->guard($request)) {
            return $response;
        }

        $role = $request->session()->get('admin_role');

        // SUBADMIN PERMISSIONS
        if ($role === 'subadmin') {
            $data = $request->validate([
                'order_status' => 'required|in:Pending,Delivered',
            ]);

            $order = DB::table('orders')
                ->where('id', $id)
                ->first();

            abort_if(!$order, 404);

            if ($order->order_status === 'Cancelled') {
                return back()->with(
                    'error',
                    'A cancelled order cannot be updated by a subadmin.'
                );
            }

            DB::table('orders')
                ->where('id', $id)
                ->update([
                    'order_status' => $data['order_status'],
                ]);

            return redirect()
                ->route('admin.orders.show', $id)
                ->with('success', 'Order status updated.');
        }

        // SUPERADMIN PERMISSIONS
        if ($role !== 'superadmin') {
            abort(403, 'You are not authorized to update orders.');
        }

        $data = $request->validate([
            'order_status' => 'required|in:Pending,Confirmed,Processing,Shipped,Delivered,Cancelled',
            'payment_status' => 'required|in:Pending,Paid,Failed,Refunded',
        ]);

        try {
            DB::transaction(function () use ($id, $data) {

                $order = DB::table('orders')
                    ->where('id', $id)
                    ->lockForUpdate()
                    ->first();

                abort_if(!$order, 404);

                // Restore stock when an order is cancelled.
                if (
                    $order->order_status !== 'Cancelled' &&
                    $data['order_status'] === 'Cancelled'
                ) {
                    $items = DB::table('order_items')
                        ->where('order_id', $id)
                        ->get();

                    foreach ($items as $item) {
                        if ($item->product_id) {
                            DB::table('products')
                                ->where('id', $item->product_id)
                                ->increment('stock', $item->quantity);
                        }
                    }
                }

                // Reduce stock when a cancelled order is reopened.
                if (
                    $order->order_status === 'Cancelled' &&
                    $data['order_status'] !== 'Cancelled'
                ) {
                    $items = DB::table('order_items')
                        ->where('order_id', $id)
                        ->get();

                    foreach ($items as $item) {
                        if ($item->product_id) {
                            $affected = DB::table('products')
                                ->where('id', $item->product_id)
                                ->where('stock', '>=', $item->quantity)
                                ->decrement('stock', $item->quantity);

                            if (!$affected) {
                                throw new RuntimeException(
                                    'Insufficient stock to reopen this order.'
                                );
                            }
                        }
                    }
                }

                DB::table('orders')
                    ->where('id', $id)
                    ->update($data);
            });

        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());

        } catch (Throwable $e) {
            Log::error('Admin order update failed: ' . $e->getMessage());

            return back()->with(
                'error',
                'Unable to update the order. Please try again.'
            );
        }

        return redirect()
            ->route('admin.orders.show', $id)
            ->with('success', 'Order status updated.');
    }
}
