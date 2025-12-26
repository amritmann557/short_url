<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Create Company
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded p-6">

                <form method="POST" action="{{ route('companies.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Company Name
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="mt-1 block w-full border rounded px-3 py-2"
                               required>
                        @error('name')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('companies.index') }}"
                           class="mr-3 px-4 py-2 border rounded text-sm">
                            Cancel
                        </a>

                        <button class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">
                            Create
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
