<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold">Short URLs</h2>
    </x-slot>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-4 border-b">Code</th>
                    <th class="p-4 border-b">Original URL</th>
                </tr>
            </thead>
            <tbody>
                @forelse($urls as $url)
                    <tr class="hover:bg-gray-50">
                        <td class="p-4 border-b font-mono">{{ $url->code }}</td>
                        <td class="p-4 border-b">
                            {{ $url->original_url }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="p-6 text-center text-gray-500">
                            No URLs available
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
