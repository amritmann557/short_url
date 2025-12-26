<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Invitations
        </h2>
    </x-slot>

    <div class="p-6">
        <a href="{{ route('invite.create') }}"
           class="mb-4 inline-block px-4 py-2 bg-blue-600 text-white rounded">
            + Create Invitation
        </a>

        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">Email</th>
                    <th class="border p-2">Role</th>
                    <th class="border p-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invitations as $invite)
                    <tr>
                        <td class="border p-2">{{ $invite->email }}</td>
                        <td class="border p-2">{{ $invite->role->name }}</td>
                        <td class="border p-2">
                            {{ $invite->accepted_at ? 'Accepted' : 'Pending' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
