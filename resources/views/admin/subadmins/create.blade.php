
@extends('admin.layout')

@section('title', 'Add Subadmin')
@section('heading', 'Add New Subadmin')

@section('content')

<div class="admin-card" style="max-width:650px">
    <h2>Create Subadmin Account</h2>

    <form method="POST" action="{{ route('admin.subadmins.store') }}">
        @csrf

        <label>Full Name</label>
        <input type="text" name="name"
               value="{{ old('name') }}"
               placeholder="Enter full name" required>

        <label>Email Address</label>
        <input type="email" name="email"
               value="{{ old('email') }}"
               placeholder="Enter email address" required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Minimum 8 characters" required>

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation"
               placeholder="Confirm password" required>

        <button type="submit">Create Subadmin</button>

        <a href="{{ route('admin.subadmins') }}"
           style="margin-left:10px;color:#182522">
            Cancel
        </a>
    </form>
</div>

@endsection
