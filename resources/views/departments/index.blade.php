@extends('layouts.app')

@section('content')

<div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Manajemen Departemen</h1>
            <p class="text-gray-500 text-sm mt-1">
                Kelola data departemen perusahaan
            </p>
        </div>

        <a href="{{ route('departments.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow transition duration-200">
            + Tambah Departemen
        </a>
    </div>

    <!-- Alert Success -->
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
                    <th class="p-4 rounded-l-lg">Nama Departemen</th>
                    <th class="p-4 rounded-r-lg text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse($departments as $department)
                <tr class="hover:bg-gray-50 transition duration-150">
                    <td class="p-4 font-medium text-gray-700">
                        {{ $department['nama_department'] }}
                    </td>

                    <td class="p-4 text-center space-x-3">

                        <!-- Edit Button -->
                        <a href="{{ route('departments.edit', $department['id']) }}"
                           class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-md text-sm transition">
                            Edit
                        </a>

                        <!-- Delete Button -->
                        <form action="{{ route('departments.destroy', $department['id']) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Yakin ingin menghapus departemen ini?')">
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
                    <td colspan="2" class="p-6 text-center text-gray-400">
                        Belum ada data departemen.
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</div>

@endsection