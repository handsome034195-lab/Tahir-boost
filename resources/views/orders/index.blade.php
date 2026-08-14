<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Orders - Tahir Boost</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7fb;
            color: #1f2937;
        }

        .navbar {
            background: #111827;
            color: white;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 21px;
            font-weight: bold;
        }

        .nav-right {
            font-size: 14px;
            color: #d1d5db;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 15px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .page-title {
            margin: 0;
            font-size: 27px;
            font-weight: 700;
        }

        .subtitle {
            margin-top: 6px;
            color: #6b7280;
            font-size: 14px;
        }

        .create-btn {
            background: #16a34a;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 8px;
            font-weight: 600;
            display: inline-block;
        }

        .create-btn:hover {
            background: #15803d;
        }

        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 17px;
            font-weight: 700;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th {
            background: #f9fafb;
            color: #374151;
            font-size: 13px;
            text-align: left;
            padding: 14px 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
            vertical-align: middle;
        }

        tr:hover td {
            background: #f9fafb;
        }

        .service {
            font-weight: 600;
            color: #111827;
        }

        .link {
            max-width: 280px;
            word-break: break-all;
            color: #4b5563;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            background: #dcfce7;
            color: #166534;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .edit-btn,
        .delete-btn {
            border: none;
            text-decoration: none;
            padding: 7px 11px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .edit-btn {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .delete-btn {
            background: #fee2e2;
            color: #dc2626;
        }

        .delete-form {
            margin: 0;
        }

        .empty {
            text-align: center;
            padding: 40px 20px;
            color: #6b7280;
        }

        @media (max-width: 650px) {
            .navbar {
                padding: 14px 15px;
            }

            .logo {
                font-size: 18px;
            }

            .container {
                margin: 20px auto;
                padding: 0 10px;
            }

            .page-header {
                align-items: flex-start;
            }

            .page-title {
                font-size: 23px;
            }

            .create-btn {
                padding: 9px 12px;
                font-size: 13px;
                white-space: nowrap;
            }

            .card-header {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <div class="logo">🚀 Tahir Boost</div>
        <div class="nav-right">Orders Panel</div>
    </div>

    <div class="container">

        <div class="page-header">
            <div>
                <h1 class="page-title">Orders</h1>
                <div class="subtitle">
                    Manage and monitor all customer orders
                </div>
            </div>

            <a href="{{ route('orders.create') }}" class="create-btn">
                + Create Order
            </a>
        </div>

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">

            <div class="card-header">
                All Orders
            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Service</th>
                            <th>Link</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($orders as $order)

                            <tr>

                                <td>
                                    #{{ $order->id }}
                                </td>

                                <td class="service">
                                    {{ $order->service }}
                                </td>

                                <td class="link">
                                    {{ $order->link }}
                                </td>

                                <td>
                                    {{ $order->quantity }}
                                </td>

                                <td>
                                    {{ $order->price }}
                                </td>

                                <td>

<a href="{{ route('orders.status', $order->id) }}" class="status" style="text-decoration:none; cursor:pointer;">
    {{ $order->status }}
</a>
                                </td>

                                <td>
                                    <div class="actions">

                                        <a
                                            href="{{ route('orders.edit', $order->id) }}"
                                            class="edit-btn"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('orders.delete', $order->id) }}"
                                            method="POST"
                                            class="delete-form"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="delete-btn"
                                                onclick="return confirm('Are you sure you want to delete this order?')"
                                            >
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty">
                                    No orders found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>
        </div>

    </div>

</body>
</html>
