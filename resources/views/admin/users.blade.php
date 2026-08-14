<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Tahir Boost</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
        }

        .header {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: white;
            padding: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .header p {
            margin: 6px 0 0;
            opacity: .9;
            font-size: 14px;
        }

        .container {
            max-width: 1100px;
            margin: 25px auto;
            padding: 0 15px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #f3f4f6;
            padding: 13px;
            text-align: left;
            font-size: 13px;
        }

        td {
            padding: 13px;
            border-top: 1px solid #e5e7eb;
            font-size: 14px;
        }

        .user-name {
            font-weight: bold;
        }

        .email {
            color: #6b7280;
            font-size: 13px;
        }

        .balance {
            font-weight: bold;
            color: #16a34a;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .actions form {
            display: flex;
            gap: 5px;
        }

        input {
            width: 110px;
            padding: 8px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            outline: none;
        }

        input:focus {
            border-color: #2563eb;
        }

        button {
            border: none;
            padding: 8px 12px;
            border-radius: 7px;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .add {
            background: #16a34a;
        }

        .deduct {
            background: #f59e0b;
        }

        .delete {
            background: #dc2626;
            text-decoration: none;
            display: inline-block;
            padding: 8px 12px;
            border-radius: 7px;
            color: white;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #6b7280;
        }

        @media (max-width: 600px) {
            .header h1 {
                font-size: 20px;
            }

            .container {
                margin-top: 15px;
            }

            .card {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

<div class="header">
    <h1>🚀 Tahir Boost</h1>
    <p>Users Management Panel</p>
</div>

<div class="container">

    <div class="card">

        <div class="title">
            👥 All Users
        </div>

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Balance</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($users as $user)

                    <tr>

                        <td>
                            #{{ $user->id }}
                        </td>

                        <td>
                            <div class="user-name">
                                {{ $user->name }}
                            </div>
                        </td>

                        <td>
                            <div class="email">
                                {{ $user->email }}
                            </div>
                        </td>

                        <td>
                            <span class="balance">
                                PKR {{ number_format($user->balance ?? 0, 2) }}
                            </span>
                        </td>

                        <td>

                            <div class="actions">

                                <form action="/admin/users/{{ $user->id }}/add-balance" method="POST">
                                    @csrf

                                    <input
                                        type="number"
                                        name="amount"
                                        min="1"
                                        placeholder="Amount"
                                        required
                                    >

                                    <button type="submit" class="add">
                                        + Add
                                    </button>
                                </form>


                                <form action="/admin/users/{{ $user->id }}/deduct-balance" method="POST">
                                    @csrf

                                    <input
                                        type="number"
                                        name="amount"
                                        min="1"
                                        placeholder="Amount"
                                        required
                                    >

                                    <button type="submit" class="deduct">
                                        − Deduct
                                    </button>
                                </form>


                                <a
                                    href="/admin/users/delete/{{ $user->id }}"
                                    class="delete"
                                    onclick="return confirm('Delete this user?')"
                                >
                                    🗑 Delete
                                </a>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="empty">
                            No users found.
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
