<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800">
            🚀 Tahir Boost Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- Balance -->
                <div class="bg-green-500 text-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-bold">💰 Balance</h3>
                    <p class="text-3xl font-bold mt-2">
                        PKR {{ Auth::user()->balance }}
                    </p>
                </div>

                <!-- Total Orders -->
                <div class="bg-blue-500 text-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-bold">📦 Total Orders</h3>
                   <p class="text-3xl font-bold mt-2">{{ $totalOrders }}</p>
                </div>

                <!-- Pending Orders -->
                <div class="bg-yellow-500 text-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-bold">⏳ Pending Orders</h3>
                   <p class="text-3xl font-bold mt-2">{{ $pendingOrders }}</p>
                </div>

                <!-- Completed -->
                <div class="bg-purple-600 text-white rounded-xl shadow p-6">
                    <h3 class="text-lg font-bold">✅ Completed</h3>
                   <p class="text-3xl font-bold mt-2">{{ $completedOrders }}</p>
                </div>

            </div>

            <div class="mt-8 bg-white rounded-xl shadow p-6">
                <h3 class="text-xl font-bold mb-4">
                    Welcome to Tahir Boost 🚀
                </h3>

                <p class="text-gray-700 mb-6">
                    Your professional SMM Panel is ready.
                </p>

                <div class="flex flex-wrap gap-3">
                <a href="{{ route('orders.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                        ➕ New Order
                    </a>

                    <a href="{{ route('orders.index') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg">
                        📋 Orders
                    </a>

                    <a href="{{ route('services.index') }}" class="bg-gray-800 text-white px-4 py-2 rounded-lg">
                        ⚙️ Services
                    <a href="{{ route('payments.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg">
                        💰 Add Funds
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
