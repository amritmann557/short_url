<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Create Invitation
        </h2>
    </x-slot>

    <div class="p-6 max-w-xl">
        <form method="POST" action="{{ route('invite.store') }}">
            @csrf

            <div class="mb-4">
                <label>Email</label>
                <input name="email" type="email" required
                       class="w-full border p-2">
            </div>

            <div class="mb-4">
                <label>Role</label>
                <select name="role" class="w-full border p-2">
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}">
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if(auth()->user()->hasRole('SuperAdmin'))
                <div class="mb-4">
                    <label>Company Name</label>
                    <input name="company_name"
                           class="w-full border p-2">
                </div>
            @endif

            <button class="px-4 py-2 bg-green-600 text-white rounded">
                Send Invitation
            </button>
        </form>
    </div>
</x-app-layout>
