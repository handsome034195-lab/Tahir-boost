<!DOCTYPE html>
<html>
<head>
    <title>Tahir Best Booster</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .header {
            background: #0f766e;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            font-size: 20px;
            font-weight: bold;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 15px;
            margin-top: 10px;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 18px;
            text-decoration: none;
            text-align: center;
            box-sizing: border-box;
        }

        .blue {
            background: #2563eb;
        }

        .green {
            background: #16a34a;
        }

        .orange {
            background: #ea580c;
        }

        .purple {
            background: #7c3aed;
        }

        .teal {
            background: #0f766e;
        }

        .red {
            background: #dc2626;
        }

        .logout {
            width: 100%;
            padding: 15px;
            margin-top: 10px;
            border: none;
            border-radius: 8px;
            color: white;
            background: #dc2626;
            font-size: 18px;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>🚀 Tahir Best Booster</h1>
</div>

<div class="container">

    <div class="card">
        📦 Orders : {{ \App\Models\Order::count() }}
    </div>

    <div class="card">
        👥 Users : {{ \App\Models\User::count() }}
    </div>

    <div class="card">
        💰 Balance : PKR {{ \App\Models\Order::sum('price') }}
    </div>

    <a href="/admin/orders" class="btn blue">
        📦 Orders
    </a>

    <a href="/admin/users" class="btn green">
        👥 Users
    </a>

    <a href="/admin/payments" class="btn orange">
        💳 Payments
    </a>

    <a href="{{ route('services.index') }}" class="btn purple">
        🛠️ Services
    </a>

    <a href="/admin/settings" class="btn teal">
        ⚙️ Settings
    </a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout">
            🚪 Logout
        </button>
    </form>

</div>

</body>
</html>
