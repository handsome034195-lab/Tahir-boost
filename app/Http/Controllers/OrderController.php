<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function adminIndex()
    {
        $orders = Order::latest()->get();

        return view('admin.orders', compact('orders'));
    }

    public function create()
    {
        $services = Service::latest()->get();

        return view('admin.create-order', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service' => 'required|integer',
            'link' => 'required|url',
            'quantity' => 'required|integer|min:1',
        ]);

        $user = Auth::user();

        $service = Service::findOrFail($request->service);


if ((int) $service->status !== 1) {

            return back()->with('error', 'This service is not available.');
        }

        if ($request->quantity < $service->min_order) {
            return back()->with(
                'error',
                'Minimum order is ' . $service->min_order
            );
        }

        if ($request->quantity > $service->max_order) {
            return back()->with(
                'error',
                'Maximum order is ' . $service->max_order
            );
        }

        $price = $service->price * $request->quantity;

        if ($user->balance < $price) {
            return back()->with('error', 'Insufficient Balance');
        }

        $user->balance -= $price;
        $user->save();

        Order::create([
            'user_id' => $user->id,
            'service' => $service->name,
            'link' => $request->link,
            'quantity' => $request->quantity,
            'price' => $price,
            'status' => 'Pending',
        ]);

        return redirect('/orders')
            ->with('success', 'Order Created Successfully');
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);

        return view('admin.edit-order', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $order->update([
            'service' => $request->service,
            'link' => $request->link,
            'quantity' => $request->quantity,
            'price' => $request->price,
        ]);

        return redirect('/orders');
    }

    public function delete($id)
    {
        Order::findOrFail($id)->delete();

        return redirect('/orders');
    }

    public function status($id)
    {
        $order = Order::findOrFail($id);

        if ($order->status == 'Pending') {
            $order->status = 'Completed';
        } else {
            $order->status = 'Pending';
        }

        $order->save();

        return redirect('/orders');
    }
}
