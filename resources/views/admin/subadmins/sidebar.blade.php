
<aside class="admin-sidebar" style="width:230px;flex:0 0 230px;background:#182522;color:white;padding:24px;min-height:100vh">

    <h2 style="color:#d5b36b">AMD ADMIN</h2>

    <p style="color:#d5b36b">
        {{ ucfirst(session('admin_role', 'admin')) }}
    </p>

    <p>
        <a style="color:white" href="{{ route('admin.dashboard') }}">
            Dashboard
        </a>
    </p>

    @if(session('admin_role') === 'superadmin')

        <p>
            <a style="color:white" href="{{ route('admin.products') }}">
                Products
            </a>
        </p>

        <p>
            <a style="color:white" href="{{ route('admin.subadmins') }}">
                Manage Subadmins
            </a>
        </p>

    @endif

    <p>
        <a style="color:white" href="{{ route('admin.orders') }}">
            Orders
        </a>
    </p>

    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf

        <button type="submit"
                style="background:#b18a45;color:white;border:0;padding:9px 14px;cursor:pointer">
            Sign out
        </button>
    </form>

</aside>
