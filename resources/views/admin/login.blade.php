<x-admin-layout>
    <form method="POST" action="{{ route('admins.login.store') }}" class="space-y-3 max-w-sm">
        @csrf
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="border p-2 w-full" required>
        <input type="password" name="password" placeholder="Password" class="border p-2 w-full" required>
        <button class="bg-blue-600 text-white px-4 py-2">Login</button>
    </form>
</x-admin-layout>
