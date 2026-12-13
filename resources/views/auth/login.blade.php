@extends('layouts.store')
@section('title','Sign in | AMD Perfumes')
@section('content')
<main class="content" style="max-width:520px"><h1>Sign in</h1>
<form method="post" action="{{ route('login.post') }}">@csrf
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
<label>Password</label><input type="password" name="password" required>
<button class="button">SIGN IN</button></form>
<p>New here? <a href="{{ route('register') }}">Create an account</a></p></main>
@endsection
