<x-app-layout>

    <div class="max-w-6xl mx-auto py-8 px-4">

        <div class="bg-white rounded-xl shadow-sm p-6">

            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        💰 Add Funds
                    </h2>

                    <p class="text-gray-500 text-sm mt-1">
                        Add balance to your Tahir Boost account
                    </p>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-5">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('payments.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-5">

                @csrf

                <div>
                    <label class="block font-semibold text-gray-700 mb-2">
                        Amount
                    </label>

                    <input
                        type="number"
                        name="amount"
                        min="100"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        placeholder="Enter amount"
                    >
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-2">
                        Payment Method
                    </label>

                    <select
                        name="payment_method"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3">

                        <option value="">Select Payment Method</option>
                        <option value="JazzCash">JazzCash</option>
                        <option value="EasyPaisa">EasyPaisa</option>

                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-2">
                        Transaction ID
                    </label>

                    <input
                        type="text"
                        name="transaction_id"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                        placeholder="Enter transaction ID"
                    >
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-2">
                        Payment Screenshot
                    </label>

                    <input
                        type="file"
                        name="screenshot"
                        accept="image/jpeg,image/jpg,image/png"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg">

                    💳 Submit Payment

                </button>

            </form>

        </div>

    </div>

</x-app-layout>
