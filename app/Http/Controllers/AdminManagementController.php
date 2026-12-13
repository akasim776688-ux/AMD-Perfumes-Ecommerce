<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    private function authorizeSuperadmin(Request $request)
    {
        $adminId = $request->session()->get('admin_id');

        if (!$adminId) {
            return redirect()->route('admin.login');
        }

        $admin = DB::table('admins')->where('id', $adminId)->first();

        if (!$admin || (int) $admin->is_active !== 1) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->with('error', 'Your account is inactive or unavailable.');
        }

        if ($admin->role !== 'superadmin') {
            abort(403, 'Only Superadmin can manage Subadmins.');
        }

        return null;
    }

    public function index(Request $request)
    {
        if ($response = $this->authorizeSuperadmin($request)) {
            return $response;
        }

        $subadmins = DB::table('admins')
            ->where('role', 'subadmin')
            ->orderByDesc('id')
            ->get();

        return view('admin.subadmins.index', compact('subadmins'));
    }

    public function create(Request $request)
    {
        if ($response = $this->authorizeSuperadmin($request)) {
            return $response;
        }

        return view('admin.subadmins.create');
    }

    public function store(Request $request)
    {
        if ($response = $this->authorizeSuperadmin($request)) {
            return $response;
        }

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:admins,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        DB::table('admins')->insert([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'subadmin',
            'is_active' => 1,
            'created_at' => now(),
        ]);

        return redirect()->route('admin.subadmins')
            ->with('success', 'Subadmin created successfully.');
    }

    public function edit(Request $request, $id)
    {
        if ($response = $this->authorizeSuperadmin($request)) {
            return $response;
        }

        $subadmin = DB::table('admins')
            ->where('id', $id)
            ->where('role', 'subadmin')
            ->first();

        abort_if(!$subadmin, 404);

        return view('admin.subadmins.edit', compact('subadmin'));
    }

    public function update(Request $request, $id)
    {
        if ($response = $this->authorizeSuperadmin($request)) {
            return $response;
        }

        $subadmin = DB::table('admins')
            ->where('id', $id)
            ->where('role', 'subadmin')
            ->first();

        abort_if(!$subadmin, 404);

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:admins,email,' . $id,
        ]);

        DB::table('admins')
            ->where('id', $id)
            ->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

        return redirect()->route('admin.subadmins')
            ->with('success', 'Subadmin updated successfully.');
    }

    public function toggleStatus(Request $request, $id)
    {
        if ($response = $this->authorizeSuperadmin($request)) {
            return $response;
        }

        $subadmin = DB::table('admins')
            ->where('id', $id)
            ->where('role', 'subadmin')
            ->first();

        abort_if(!$subadmin, 404);

        DB::table('admins')
            ->where('id', $id)
            ->update([
                'is_active' => $subadmin->is_active ? 0 : 1,
            ]);

        return redirect()->route('admin.subadmins')
            ->with('success', 'Subadmin status updated successfully.');
    }

    public function resetPassword(Request $request, $id)
    {
        if ($response = $this->authorizeSuperadmin($request)) {
            return $response;
        }

        $subadmin = DB::table('admins')
            ->where('id', $id)
            ->where('role', 'subadmin')
            ->first();

        abort_if(!$subadmin, 404);

        $data = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        DB::table('admins')
            ->where('id', $id)
            ->update([
                'password' => Hash::make($data['password']),
            ]);

        return redirect()->route('admin.subadmins')
            ->with('success', 'Subadmin password reset successfully.');
    }
}
