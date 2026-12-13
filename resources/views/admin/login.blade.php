
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AMD Perfumes - Admin Login</title>

    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">

    <style>
        .login-wrap {
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #f5f3ef;
            padding: 20px;
        }

        .login-card {
            background: white;
            padding: 32px;
            width: min(460px, 95vw);
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
        }

        .role-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin: 22px 0;
        }

        .role-option {
            border: 2px solid #ddd;
            background: #fff;
            color: #182522;
            padding: 18px 10px;
            border-radius: 10px;
            cursor: pointer;
            text-align: center;
            transition: .2s;
        }

        .role-option:hover {
            border-color: #b18a45;
        }

        .role-option.active {
            border-color: #b18a45;
            background: #fbf6ec;
        }

        .role-option strong {
            display: block;
            margin-bottom: 6px;
        }

        .role-option small {
            color: #666;
        }

        .login-card label {
            display: block;
            margin-top: 14px;
        }

        .login-card input {
            box-sizing: border-box;
            display: block;
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .login-card button[type="submit"] {
            width: 100%;
            padding: 13px;
            margin-top: 20px;
            background: #b18a45;
            color: white;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: .2s;
        }

        .login-card button[type="submit"]:hover {
            background: #927039;
        }

        .error {
            color: #a00;
            background: #fff0f0;
            padding: 10px;
            border-radius: 5px;
        }

        .login-card h1,
        .login-card > p {
            text-align: center;
        }
    </style>
</head>

<body class="login-wrap">

<div class="login-card">

    <h1>AMD Perfumes</h1>
    <p>Administrator Portal</p>

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <h3>Select your admin panel</h3>

    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf

        <input type="hidden"
               name="login_as"
               id="loginRole"
               value="{{ old('login_as', 'superadmin') }}">

        <div class="role-options">

            <button type="button"
                    class="role-option"
                    id="superadminOption"
                    onclick="selectRole('superadmin')">

                <strong>Superadmin</strong>
                <small>Full access</small>

            </button>

            <button type="button"
                    class="role-option"
                    id="subadminOption"
                    onclick="selectRole('subadmin')">

                <strong>Subadmin</strong>
                <small>Order management</small>

            </button>

        </div>

        <label>Email</label>
        <input type="email"
               name="email"
               value="{{ old('email') }}"
               placeholder="Enter your email"
               required>

        <label>Password</label>
        <input type="password"
               name="password"
               placeholder="Enter your password"
               required>

        <button type="submit">Sign in</button>

    </form>

    <p>
        <a href="{{ route('home') }}">← Back to store</a>
    </p>

</div>

<script>
    function selectRole(role) {

        document.getElementById('loginRole').value = role;

        document.getElementById('superadminOption')
            .classList.toggle('active', role === 'superadmin');

        document.getElementById('subadminOption')
            .classList.toggle('active', role === 'subadmin');
    }

    selectRole(document.getElementById('loginRole').value);
</script>

</body>
</html>
