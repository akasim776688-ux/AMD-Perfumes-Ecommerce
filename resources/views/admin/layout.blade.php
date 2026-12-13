<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title','AMD Admin')</title><link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}"><style>
.admin-main{padding:28px;flex:1;min-width:0}.admin-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}.admin-top h1{margin:0}.admin-card{background:#fff;padding:22px;border-radius:12px;margin-bottom:20px}.admin-table{width:100%;border-collapse:collapse}.admin-table th,.admin-table td{padding:12px;border-bottom:1px solid #eee;text-align:left}.admin-button,.admin-main button{display:inline-block;padding:10px 15px;background:#b18a45;color:white;border:0;border-radius:5px;text-decoration:none;cursor:pointer}.admin-main input,.admin-main select,.admin-main textarea{display:block;width:100%;padding:10px;margin:6px 0 16px;border:1px solid #ddd;border-radius:5px}.stat-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px}.stat{background:#fff;padding:20px;border-radius:10px}.stat strong{display:block;font-size:26px;margin-top:8px}.flash{padding:12px;background:#f5ead5;margin-bottom:15px}.admin-main form.inline{display:inline}.admin-main .thumb{width:55px;height:55px;object-fit:contain}.login-wrap{min-height:100vh;display:grid;place-items:center;background:#f5f3ef}.login-card{background:white;padding:32px;width:min(420px,92vw);border-radius:12px}.login-card input{display:block;width:100%;padding:12px;margin:8px 0 18px}.login-card button{padding:12px 18px;background:#b18a45;color:white;border:0}.admin-main .error{color:#a00}
</style></head><body>
<div class="admin-shell">
@include('admin.sidebar')
<main class="admin-main">
<div class="admin-top"><h1>@yield('heading')</h1><span>{{ session('admin_name') }}</span></div>
@if(session('success'))<div class="flash">{{ session('success') }}</div>@endif
@if(session('error'))<div class="flash">{{ session('error') }}</div>@endif
@if($errors->any())<div class="flash">{{ $errors->first() }}</div>@endif
@yield('content')
</main></div></body></html>
