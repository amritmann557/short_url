<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            Super Admin Dashboard
        </h2>
    </x-slot>

    <div class="space-y-6">

        <!-- Action Card -->
        <div class="bg-white p-6 rounded shadow flex justify-between items-center">
            <div>
                <h3 class="text-lg font-semibold">Manage Companies</h3>
                <p class="text-sm text-gray-500">
                    Create companies and invite admins
                </p>
            </div>

            <a href="{{ route('invite.create') }}"
               class="px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                + New Company
            </a>
        </div>

        <!-- Companies Table -->
        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="p-4 border-b">Company</th>
                        <th class="p-4 border-b text-center">Users</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($companies as $company)
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 border-b">{{ $company->name }}</td>
                            <td class="p-4 border-b text-center">
                                {{ $company->users_count }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>
