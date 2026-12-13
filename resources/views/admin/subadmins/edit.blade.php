
@extends('admin.layout')

@section('title', 'Edit Subadmin')
@section('heading', 'Edit Subadmin')

@section('content')

<div class="admin-card" style="max-width:650px">
    <h2>Update Account Details</h2>

    <form method="POST"
          action="{{ route('admin.subadmins.update', $subadmin->id) }}">
        @csrf
        @method('PUT')

        <label>Full Name</label>
        <input type="text" name="name"
               value="{{ old('name', $subadmin->name) }}" required>

        <label>Email Address</label>
        <input type="email" name="email"
               value="{{ old('email', $subadmin->email) }}" required>

        <button type="submit">Save Changes</button>

        <a href="{{ route('admin.subadmins') }}"
           style="margin-left:10px;color:#182522">
            Back
        </a>
    </form>
</div>

<div class="admin-card" style="max-width:650px">
    <h2>Reset Subadmin Password</h2>

    <form method="POST"
          action="{{ route('admin.subadmins.reset-password', $subadmin->id) }}">
        @csrf

        <label>New Password</label>
        <input type="password" name="password"
               placeholder="Enter new password" required>

        <label>Confirm New Password</label>
        <input type="password" name="password_confirmation"
               placeholder="Confirm new password" required>

        <button type="submit">Reset Password</button>
    </form>
</div>

@endsection
