<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Invite Card -->
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-semibold mb-2">Invite Users</h3>
            <p class="text-sm text-gray-500 mb-4">
                Add members to your company
            </p>
            <a href="{{ route('invite.create') }}"
               class="inline-block px-4 py-2 bg-green-600 text-white rounded">
                Invite Member
            </a>
        </div>

        <!-- URLs Card -->
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-semibold mb-2">Short URLs</h3>
            <p class="text-sm text-gray-500 mb-4">
                View URLs created by other companies
            </p>
            <a href="{{ route('short-urls.index') }}"
               class="inline-block px-4 py-2 bg-blue-600 text-white rounded">
                View URLs
            </a>
        </div>

    </div>

    <div class="mt-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
        ⚠️ You are not allowed to create short URLs.
    </div>
</x-app-layout>
