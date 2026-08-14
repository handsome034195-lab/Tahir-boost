<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::latest()->get();

        return view('admin.payments.index', compact('payments'));
    }

    public function approve($id)
    {
        $payment = Payment::findOrFail($id);

        if ($payment->status == 'Pending') {
            $user = User::findOrFail($payment->user_id);

            $user->balance += $payment->amount;
            $user->save();

            $payment->status = 'Approved';
            $payment->save();
        }

        return redirect()->back()->with('success', 'Payment approved successfully.');
    }

    public function reject($id)
    {
        $payment = Payment::findOrFail($id);

        if ($payment->status == 'Pending') {
            $payment->status = 'Rejected';
            $payment->save();
        }

        return redirect()->back()->with('success', 'Payment rejected successfully.');
    }
}
