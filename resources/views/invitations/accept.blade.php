<x-guest-layout>
    <div class="max-w-md mx-auto mt-10 p-6 bg-white shadow">
        <h2 class="text-xl font-bold mb-4">Accept Invitation</h2>

        <form method="POST" action="">
            @csrf

            <div class="mb-4">
                <label>Name</label>
                <input name="name" required class="w-full border p-2">
            </div>

            <div class="mb-4">
                <label>Password</label>
                <input type="password" name="password" required class="w-full border p-2">
            </div>

            <div class="mb-4">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" required class="w-full border p-2">
            </div>

            <button class="w-full bg-green-600 text-white py-2 rounded">
                Create Account
            </button>
        </form>
    </div>
</x-guest-layout>
