<x-app-layout>

<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Payment Requests</h2>

    <table class="w-full border border-gray-300">
        <thead>
            <tr class="bg-gray-200">
                <th class="border p-2">ID</th>
                <th class="border p-2">User</th>
                <th class="border p-2">Amount</th>
                <th class="border p-2">Method</th>
                <th class="border p-2">Transaction ID</th>
                <th class="border p-2">Screenshot</th>
                <th class="border p-2">Status</th>
                <th class="border p-2">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($payments as $payment)
            <tr>
                <td class="border p-2">{{ $payment->id }}</td>
                <td class="border p-2">{{ $payment->user_id }}</td>
                <td class="border p-2">{{ $payment->amount }}</td>
                <td class="border p-2">{{ $payment->payment_method }}</td>
                <td class="border p-2">{{ $payment->transaction_id }}</td>

                <td class="border p-2">
                    <a href="{{ asset('storage/'.$payment->screenshot) }}" target="_blank">
                        View
                    </a>
                </td>

                <td class="border p-2">
                    {{ ucfirst($payment->status) }}
                </td>

                <td class="border p-2">

@if (strtolower($payment->status) == 'pending')
                        <form action="{{ route('admin.payments.approve', $payment->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-2 py-1 rounded">
                                Approve
                            </button>
                        </form>

                        <form action="{{ route('admin.payments.reject', $payment->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="bg-red-600 text-white px-2 py-1 rounded">
                                Reject
                            </button>
                        </form>

                    @else
                        {{ ucfirst($payment->status) }}
                    @endif
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="8" class="border p-2 text-center">
                    No payment requests found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

</x-app-layout>
