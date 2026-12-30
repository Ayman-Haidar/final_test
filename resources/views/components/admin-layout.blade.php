<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="max-w-4xl mx-auto p-6">
    @auth('admin')
        <nav class="flex gap-4 mb-6">
            <a href="{{ route('admins.products.index') }}">Products</a>
            <a href="{{ route('admins.orders.index') }}">Orders</a>
            <form method="POST" action="{{ route('admins.logout') }}">@csrf <button>Logout</button></form>
        </nav>
    @endauth

    @if (session('success'))
        <p class="text-green-600 mb-4">{{ session('success') }}</p>
    @endif
    @foreach ($errors->all() as $error)
        <p class="text-red-600">{{ $error }}</p>
    @endforeach

    {{ $slot }}
</body>
</html>
