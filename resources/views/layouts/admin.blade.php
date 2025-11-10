<!DOCTYPE html>
<html lang="">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="">
    <title>Admin Panel - name</title>
    {{-- @vite(['resources/css/admin.css', 'resources/js/admin.js']) Optional: separate CSS/JS --}}
</head>
<body class="admin-theme bg-gray-50">
    <!-- Admin-specific topbar -->
    <header class="bg-blue-800 text-white p-3 flex justify-between items-center">
        <h1 class="text-xl font-bold">DMS Admin</h1>
        <div>
            <span>name </span>
            <a href="" class="ml-4 text-white hover:underline">Logout</a>
        </div>
    </header>

    <div class="flex">
        <!-- Admin sidebar (more detailed) -->
        <aside class="w-60 bg-gray-900 text-white min-h-screen p-4">
            <ul class="space-y-2">
                <li><a href="" class="block hover:text-blue-300">Dashboard</a></li>
                <li><a href="" class="block hover:text-blue-300">Rooms</a></li>
                <li><a href="" class="block hover:text-blue-300">Maintenance</a></li>
                <li><a href="" class="block hover:text-blue-300">Payments</a></li>
                <li><a href="" class="block hover:text-blue-300">Reports</a></li>
                <li><a href="" class="block hover:text-blue-300">Users</a></li>
                <li><a href="" class="block hover:text-blue-300">Settings</a></li>
            </ul>
        </aside>

        <!-- Main content -->
        <main class="flex-1 p-6">
            @include('components.alert')
            @yield('content')
        </main>
    </div>

    <!-- Admin-specific scripts (e.g., Chart.js) -->
    @stack('scripts')
</body>
</html>