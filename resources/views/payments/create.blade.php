<x-app-layout>

<div class="max-w-2xl mx-auto py-8 px-4">

    <div class="bg-white shadow-lg rounded-2xl overflow-hidden">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-5 text-white">
            <h2 class="text-2xl font-bold">
                💰 Add Funds
            </h2>

            <p class="text-sm mt-1 opacity-90">
                Add balance to your Tahir Boost account
            </p>
        </div>

        <div class="p-6">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg mb-5">
                    ✅ {{ session('success') }}
                </div>
            @endif

            {{-- Errors --}}
            @if($errors->any())
                <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg mb-5">
                    <strong>Please fix the following:</strong>

                    <ul class="list-disc ml-5 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <form action="{{ route('payments.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-5">

                @csrf


                {{-- Amount --}}
                <div>
                    <label class="block font-semibold text-gray-700 mb-2">
                        💵 Amount
                    </label>

                    <input
                        type="number"
                        name="amount"
                        min="100"
                        required
                        value="{{ old('amount') }}"
                        placeholder="Enter amount (Minimum 100 PKR)"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>


                {{-- Payment Method --}}
                <div>

                    <label class="block font-semibold text-gray-700 mb-2">
                        💳 Payment Method
                    </label>

                    <select
                        name="payment_method"
                        id="payment_method"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500"
                    >
                        <option value="JazzCash">JazzCash</option>
                        <option value="Easypaisa">Easypaisa</option>
                    </select>

                </div>


                {{-- Payment Account --}}
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-5">

                    <div class="flex items-center justify-between mb-3">

                        <h3 class="font-bold text-gray-800">
                            💳 Send Payment To
                        </h3>

                        <span
                            id="method_badge"
                            class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold"
                        >
                            JazzCash
                        </span>

                    </div>


                    {{-- JazzCash --}}
                    <div id="jazzcash_box"
                         class="bg-white border border-red-200 rounded-xl p-4">

                        <p class="font-bold text-red-600 text-lg mb-3">
                            JazzCash
                        </p>

                        <div class="mb-2">
                            <span class="text-gray-500 text-sm">
                                Account Name
                            </span>

                            <p class="font-semibold text-gray-800">
                                Muhammad Tahir
                            </p>
                        </div>

                        <div>
                            <span class="text-gray-500 text-sm">
                                Account Number
                            </span>

                            <div class="flex items-center justify-between gap-2">

                                <p class="font-bold text-gray-900 text-lg">
                                    +923419594472
                                </p>

                                <button
                                    type="button"
                                    onclick="copyNumber('+923419594472')"
                                    class="bg-red-600 text-white px-3 py-2 rounded-lg text-sm"
                                >
                                    📋 Copy
                                </button>

                            </div>

                        </div>

                    </div>


                    {{-- Easypaisa --}}
                    <div id="easypaisa_box"
                         class="bg-white border border-green-200 rounded-xl p-4 hidden">

                        <p class="font-bold text-green-600 text-lg mb-3">
                            Easypaisa
                        </p>

                        <div class="mb-2">
                            <span class="text-gray-500 text-sm">
                                Account Name
                            </span>

                            <p class="font-semibold text-gray-800">
                                Muhammad Tahir
                            </p>
                        </div>

                        <div>
                            <span class="text-gray-500 text-sm">
                                Account Number
                            </span>

                            <div class="flex items-center justify-between gap-2">

                                <p class="font-bold text-gray-900 text-lg">
                                    +923430311900
                                </p>

                                <button
                                    type="button"
                                    onclick="copyNumber('+923430311900')"
                                    class="bg-green-600 text-white px-3 py-2 rounded-lg text-sm"
                                >
                                    📋 Copy
                                </button>

                            </div>

                        </div>

                    </div>


                    {{-- Instructions --}}
                    <div class="mt-4 bg-blue-50 border border-blue-200 rounded-lg p-4">

                        <p class="font-semibold text-blue-800 mb-1">
                            📌 Payment Instructions
                        </p>

                        <p class="text-sm text-blue-700">
                            1. Send your desired amount to the selected account.
                            <br>
                            2. Enter your transaction ID below.
                            <br>
                            3. Upload the payment screenshot.
                            <br>
                            4. Submit the payment request.
                        </p>

                    </div>

                </div>


                {{-- Transaction ID --}}
                <div>

                    <label class="block font-semibold text-gray-700 mb-2">
                        🔢 Transaction ID
                    </label>

                    <input
                        type="text"
                        name="transaction_id"
                        required
                        value="{{ old('transaction_id') }}"
                        placeholder="Enter transaction ID"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500"
                    >

                </div>


                {{-- Screenshot --}}
                <div>

                    <label class="block font-semibold text-gray-700 mb-2">
                        📸 Payment Screenshot
                    </label>

                    <input
                        type="file"
                        name="screenshot"
                        accept=".jpg,.jpeg,.png"
                        required
                        class="w-full border border-gray-300 rounded-lg px-3 py-3 bg-gray-50"
                    >

                    <p class="text-xs text-gray-500 mt-1">
                        JPG, JPEG or PNG only
                    </p>

                </div>
<button type="submit" style="display:block;width:100%;background:#2563eb;color:white;padding:14px;border:0;border-radius:8px;font-weight:bold;font-size:16px;margin-top:15px;cursor:pointer;">
🪙 Submit Payment Request
</button>


            </form>

        </div>

    </div>

</div>


{{-- JavaScript --}}
<script>

const paymentMethod = document.getElementById('payment_method');

const jazzcashBox = document.getElementById('jazzcash_box');
const easypaisaBox = document.getElementById('easypaisa_box');
const methodBadge = document.getElementById('method_badge');


paymentMethod.addEventListener('change', function () {

    if (this.value === 'JazzCash') {

        jazzcashBox.classList.remove('hidden');
        easypaisaBox.classList.add('hidden');

        methodBadge.innerText = 'JazzCash';

        methodBadge.className =
            'bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold';

    } else {

        jazzcashBox.classList.add('hidden');
        easypaisaBox.classList.remove('hidden');

        methodBadge.innerText = 'Easypaisa';

        methodBadge.className =
            'bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold';

    }

});


function copyNumber(number) {

    navigator.clipboard.writeText(number);

    alert('Account number copied: ' + number);

}

</script>

</x-app-layout>
