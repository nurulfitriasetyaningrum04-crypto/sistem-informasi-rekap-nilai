<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIREKAP')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex">

    <!-- SIDEBAR -->
    <div class="w-64 h-screen bg-blue-900 text-white p-5 fixed">
        <h2 class="text-xl font-bold mb-8">SIREKAP</h2>

        <ul class="space-y-3">

            <li>
                <a href="{{ route('admin.dashboard') }}" class="block hover:bg-blue-700 p-2 rounded">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('admin.mahasiswa.index') }}" class="block hover:bg-blue-700 p-2 rounded">
                    Data Mahasiswa
                </a>
            </li>

            <li>
                <a href="{{ route('admin.dosen.index') }}" class="block hover:bg-blue-700 p-2 rounded">
                    Data Dosen
                </a>
            </li>

            <li>
                <a href="{{ route('admin.matakuliah.index') }}" class="block hover:bg-blue-700 p-2 rounded">
                    Mata Kuliah
                </a>
            </li>

            <li>
                <a href="{{ route('admin.kelas.index') }}" class="block hover:bg-blue-700 p-2 rounded">
                    Kelas
                </a>
            </li>

            <li>
                <a href="{{ route('admin.rekap') }}" class="block hover:bg-blue-700 p-2 rounded">
                    Rekap Nilai
                </a>
            </li>

            <li>
                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="block hover:bg-red-600 p-2 rounded">
                    Logout
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </li>

        </ul>
    </div>

    <!-- CONTENT -->
    <main class="ml-72 p-10 w-full">
        @yield('content')
    </main>

</div>

</body>
</html>