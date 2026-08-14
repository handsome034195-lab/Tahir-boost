<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function create()
    {
        return view('payments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'payment_method' => 'required',
            'transaction_id' => 'required|unique:payments',
            'screenshot' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $image = $request->file('screenshot')->store('payments', 'public');

        Payment::create([
            'user_id' => Auth::id(),
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'screenshot' => $image,
            'status' => 'Pending',
        ]);

        return back()->with('success', 'Payment request submitted successfully.');
    }
}
