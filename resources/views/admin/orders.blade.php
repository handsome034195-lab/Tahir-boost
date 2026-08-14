<!DOCTYPE html>
<html>
<head>
    <title>Orders - Tahir Boost</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 20px;
        }

        h2 {
            color: #222;
        }

        .create-btn {
            display: inline-block;
            background: #16a34a;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #111827;
            color: white;
        }

        .approve-btn {
            background: #16a34a;
            color: white;
            padding: 5px 9px;
            text-decoration: none;
            border-radius: 4px;
        }

        .edit-btn {
            background: #2563eb;
            color: white;
            padding: 5px 9px;
            text-decoration: none;
            border-radius: 4px;
        }

        .delete-btn {
            background: #dc2626;
            color: white;
            padding: 5px 9px;
            text-decoration: none;
            border-radius: 4px;
        }

        .completed {
            color: #16a34a;
            font-weight: bold;
        }

        .pending {
            color: #d97706;
            font-weight: bold;
        }
    </style>
</head>

<body>

<h2>🚀 Tahir Boost - Admin Orders</h2>

<a href="/orders/create" class="create-btn">+ Create Order</a>

<table>
    <tr>
        <th>ID</th>
        <th>Service</th>
        <th>Link</th>
        <th>Quantity</th>
        <th>Price</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    @foreach($orders as $order)
    <tr>
        <td>{{ $order->id }}</td>

        <td>{{ $order->service }}</td>

        <td>{{ $order->link }}</td>

        <td>{{ $order->quantity }}</td>

        <td>{{ $order->price }}</td>

        <td>
            @if($order->status == 'Completed')
                <span class="completed">Completed</span>
            @else
                <span class="pending">{{ $order->status }}</span>
            @endif
        </td>

        <td>

            @if($order->status != 'Completed')
                <a href="/orders/status/{{ $order->id }}"
                   class="approve-btn"
                   onclick="return confirm('Approve this order?')">
                    ✅ Approve
                </a>
            @endif

            <br><br>

            <a href="/orders/edit/{{ $order->id }}"
               class="edit-btn">
                Edit
            </a>

            <br><br>

            <a href="/orders/delete/{{ $order->id }}"
               class="delete-btn"
               onclick="return confirm('Delete this order?')">
                Delete
            </a>

        </td>
    </tr>
    @endforeach

</table>

</body>
</html>
