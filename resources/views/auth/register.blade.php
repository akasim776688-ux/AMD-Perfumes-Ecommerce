@extends('layouts.store')
@section('title','Create account | AMD Perfumes')
@section('content')
<main class="content" style="max-width:560px"><h1>Create account</h1>
<form method="post" action="{{ route('register.post') }}">@csrf
<label>Full name</label><input name="name" value="{{ old('name') }}" required>
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
<label>Phone</label><input name="phone" value="{{ old('phone') }}">
<label>Password</label><input type="password" name="password" minlength="8" required>
<label>Confirm password</label><input type="password" name="password_confirmation" minlength="8" required>
<button class="button">REGISTER</button></form>
<p>Already registered? <a href="{{ route('login') }}">Sign in</a></p></main>
@endsection
