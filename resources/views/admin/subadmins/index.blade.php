
@extends('admin.layout')

@section('title', 'Manage Subadmins')
@section('heading', 'Manage Subadmins')

@section('content')

<div class="admin-card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <div>
            <h2>Subadmin Accounts</h2>
            <p>Manage your order-management team.</p>
        </div>

        <a href="{{ route('admin.subadmins.create') }}" class="admin-button">
            + Add Subadmin
        </a>
    </div>
</div>

<div class="admin-card">
    <div style="overflow-x:auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($subadmins as $subadmin)
                    <tr>
                        <td>{{ $subadmin->id }}</td>
                        <td>{{ $subadmin->name }}</td>
                        <td>{{ $subadmin->email }}</td>
                        <td>
                            @if($subadmin->is_active)
                                <span style="color:green;font-weight:bold">Active</span>
                            @else
                                <span style="color:#b00020;font-weight:bold">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.subadmins.edit', $subadmin->id) }}"
                               class="admin-button">
                                Edit
                            </a>

                            <form class="inline" method="POST"
                                  action="{{ route('admin.subadmins.toggle', $subadmin->id) }}">
                                @csrf

                                <button type="submit"
                                        style="background:{{ $subadmin->is_active ? '#a83232' : '#27834a' }}">
                                    {{ $subadmin->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;padding:25px">
                            No Subadmin accounts found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
