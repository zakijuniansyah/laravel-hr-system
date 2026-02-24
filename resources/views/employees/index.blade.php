@extends('layouts.app')

@section('content')

<div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Manajemen Karyawan
            </h1>
            <p class="text-gray-500 text-sm mt-1">
                Kelola data karyawan perusahaan
            </p>
        </div>

        <a href="{{ route('employees.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow transition">
            + Tambah Karyawan
        </a>
    </div>

    <!-- Search -->
    <form method="GET" class="mb-6 flex gap-3">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama karyawan..."
               class="w-full border border-gray-300 p-3 rounded-lg 
                      focus:ring-2 focus:ring-blue-500 focus:outline-none transition">

        <button class="bg-gray-700 hover:bg-gray-800 text-white px-5 rounded-lg transition">
            Cari
        </button>
    </form>

    <!-- Alert -->
    @if (session()->has('success'))
        <div class="mb-4 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">

            <thead>
                <tr class="bg-gray-100 text-left text-gray-600 text-sm uppercase tracking-wider">
                    <th class="p-4 rounded-l-lg">Nama</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Departemen</th>
                    <th class="p-4">Jabatan</th>
                    <th class="p-4 rounded-r-lg text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse($employees as $emp)
                <tr class="hover:bg-gray-50 transition duration-150">

                    <td class="p-4 font-medium text-gray-700">
                        {{ $emp['nama'] }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ $emp['email'] }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ $emp['department']['nama_department'] ?? '-' }}
                    </td>

                    <td class="p-4 text-gray-600">
                        {{ $emp['position']['nama_jabatan'] ?? '-' }}
                    </td>

                    <td class="p-4 text-center space-x-2">

                        <a href="{{ route('employees.edit', $emp['id']) }}"
                           class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-md text-sm transition">
                            Edit
                        </a>

                        <form action="{{ route('employees.destroy', $emp['id']) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Yakin ingin menghapus karyawan ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-sm transition">
                                Hapus
                            </button>
                        </form>

                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-400">
                        Belum ada data karyawan.
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>
    </div>

</div>

@endsection