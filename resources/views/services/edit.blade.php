<x-app-layout>

    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-gray-800">
            Edit Service
        </h2>
    </x-slot>

    <div class="p-6">
        <div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">

            <form action="{{ route('services.update', $service->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block font-bold mb-2">Service Name</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ $service->name }}"
                        class="w-full border rounded p-2"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2">Category</label>
                    <input
                        type="text"
                        name="category"
                        value="{{ $service->category }}"
                        class="w-full border rounded p-2"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2">Price</label>
                    <input
                        type="number"
                        step="0.01"
                        name="price"
                        value="{{ $service->price }}"
                        class="w-full border rounded p-2"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2">Average Time</label>
                    <input
                        type="number"
                        name="average_time"
                        value="{{ $service->average_time }}"
                        class="w-full border rounded p-2"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2">Min Order</label>
                    <input
                        type="number"
                        name="min_order"
                        value="{{ $service->min_order }}"
                        class="w-full border rounded p-2"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2">Max Order</label>
                    <input
                        type="number"
                        name="max_order"
                        value="{{ $service->max_order }}"
                        class="w-full border rounded p-2"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2">Status</label>
                    <select
                        name="status"
                        class="w-full border rounded p-2"
                        required
                    >
                        <option value="1" {{ $service->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ $service->status == 0 ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <button
                    type="submit"
                    class="bg-green-600 text-white px-5 py-2 rounded"
                >
                    Update Service
                </button>

            </form>

        </div>
    </div>

</x-app-layout>
