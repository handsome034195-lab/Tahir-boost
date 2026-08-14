<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800">
            Add New Service
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('services.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Service Name</label>
                        <input type="text" name="name" class="w-full border rounded p-2" placeholder="Enter service name" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Category</label>
                        <input type="text" name="category" class="w-full border rounded p-2" placeholder="Enter category" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Price</label>
                        <input type="number" step="0.01" name="price" class="w-full border rounded p-2" placeholder="Enter price" required>
                    </div>
                   <div class="mb-4">
                        <label class="block font-bold mb-2">Average Time</label>
                        <input type="text" name="average_time" class="w-full border rounded p-2" placeholder="e.g. 5 minutes">
                    </div>
                    <div class="mb-4">
                        <label class="block font-bold mb-2">Min Order</label>
                        <input type="number" name="min_order" class="w-full border rounded p-2" placeholder="Enter minimum order" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Max Order</label>
                        <input type="number" name="max_order" class="w-full border rounded p-2" placeholder="Enter maximum order" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Status</label>
                        <select name="status" class="w-full border rounded p-2">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded">
                        Save Service
                    </button>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
