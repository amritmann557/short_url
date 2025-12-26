<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            Member Dashboard
        </h2>
    </x-slot>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="text-lg font-semibold mb-2">Short URLs</h3>
        <p class="text-sm text-gray-500 mb-4">
            You can view URLs created by other users
        </p>

        <a href="{{ route('short-urls.index') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded">
            View Short URLs
        </a>
    </div>
</x-app-layout>
