<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalOrders = Order::count();
        $completedOrders = Order::where('status', 'Completed')->count();
        $pendingOrders = Order::where('status', 'Pending')->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalOrders',
            'completedOrders',
            'pendingOrders'
        ));
    }

    public function users()
    {
        $users = User::all();

        return view('admin.users', compact('users'));
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();

        return redirect('/admin/users')->with('success', 'User deleted successfully');
    }

    public function addBalance(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->balance += $request->amount;
        $user->save();

        return redirect('/admin/users');
    }

    public function deductBalance(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->balance >= $request->amount) {
            $user->balance -= $request->amount;
            $user->save();
        }

        return redirect('/admin/users');
    }
}
