<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800">
            👥 Tahir Boost - Users Management
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4">

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                <div class="p-5 border-b">
                    <h3 class="text-xl font-bold text-gray-800">
                        All Users
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage registered users and their balances.
                    </p>
                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="text-left p-3">ID</th>
                                <th class="text-left p-3">Name</th>
                                <th class="text-left p-3">Email</th>
                                <th class="text-left p-3">Balance</th>
                                <th class="text-left p-3">Joined</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($users as $user)

                                <tr class="border-t hover:bg-gray-50">

                                    <td class="p-3">
                                        {{ $user->id }}
                                    </td>

                                    <td class="p-3 font-semibold">
                                        {{ $user->name }}
                                    </td>

                                    <td class="p-3">
                                        {{ $user->email }}
                                    </td>

                                    <td class="p-3 font-semibold text-green-600">
                                        PKR {{ number_format($user->balance ?? 0) }}
                                    </td>

                                    <td class="p-3 text-gray-500">
                                        {{ $user->created_at?->format('d M Y') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="p-6 text-center text-gray-500">
                                        No users found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>
