<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800">
            🚀 Tahir Boost - Services
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold">All Services</h3>

                    <a href="{{ route('services.create') }}"
                       style="background:#16a34a;color:white;padding:8px 16px;border-radius:6px;text-decoration:none;">
                        + Add Service
                    </a>
                </div>

                <div style="width:100%;overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr style="background:#f3f4f6;">
                                <th style="border:1px solid #ddd;padding:10px;">ID</th>
                                <th style="border:1px solid #ddd;padding:10px;">Service</th>
                                <th style="border:1px solid #ddd;padding:10px;">Price</th>
                                <th style="border:1px solid #ddd;padding:10px;">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($services as $service)
                                <tr>
                                    <td style="border:1px solid #ddd;padding:10px;">
                                        {{ $service->id }}
                                    </td>

                                    <td style="border:1px solid #ddd;padding:10px;">
                                        {{ $service->name }}
                                    </td>

                                    <td style="border:1px solid #ddd;padding:10px;">
                                        {{ $service->price }} PKR
                                    </td>

                                    <td style="border:1px solid #ddd;padding:10px;">

                                        <a href="{{ route('services.edit', $service->id) }}"
                                           style="background:#3b82f6;color:white;padding:6px 12px;border-radius:5px;text-decoration:none;display:inline-block;margin-right:5px;">
                                            Edit
                                        </a>

                                        <form action="{{ route('services.destroy', $service->id) }}"
                                              method="POST"
                                              style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    onclick="return confirm('Are you sure you want to delete this service?')"
                                                    style="background:#dc2626;color:white;padding:6px 12px;border:none;border-radius:5px;cursor:pointer;">
                                                Delete
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
