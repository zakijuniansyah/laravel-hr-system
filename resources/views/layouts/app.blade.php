<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HR System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-gray-200 flex flex-col">

        <div class="p-6 border-b border-gray-800">
            <h2 class="text-2xl font-bold text-white">HR System</h2>
            <p class="text-sm text-gray-400">Management Panel</p>
        </div>

        <nav class="flex-1 p-4 space-y-2">

            <a href="/dashboard"
               class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
                <span class="ml-2">Dashboard</span>
            </a>

            <a href="/departments"
               class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
                <span class="ml-2">Departemen</span>
            </a>

            <a href="/positions"
               class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
                <span class="ml-2">Jabatan</span>
            </a>

            <a href="/employees"
               class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition">
                <span class="ml-2">Karyawan</span>
            </a>

        </nav>

        <div class="p-4 border-t border-gray-800 text-sm text-gray-400">
            © {{ date('Y') }} Zaki Juniansyah
        </div>

    </aside>

    <!-- Main Content -->
    <main class="flex-1">

        <!-- Top Navbar -->
        <div class="bg-white shadow-sm p-4 flex justify-between items-center">
            <h1 class="text-lg font-semibold text-gray-700">
                Welcome Admin
            </h1>

            <form method="POST" action=">
                @csrf
                <button class="text-red-500 hover:underline text-sm">
                    Logout
                </button>
            </form>
        </div>

        <!-- Page Content -->
        <div class="p-8">
            @yield('content')
        </div>

    </main>

</div>

</body>
</html>