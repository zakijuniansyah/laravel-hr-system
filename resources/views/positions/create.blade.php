@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto">

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">
                Tambah Jabatan
            </h1>
            <p class="text-gray-500 text-sm mt-1">
                Tambahkan jabatan baru dan hubungkan dengan departemen
            </p>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('positions.store') }}" method="POST">
            @csrf

            <!-- Nama Jabatan -->
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">
                    Nama Jabatan
                </label>

                <input type="text"
                       name="nama_jabatan"
                       value="{{ old('nama_jabatan') }}"
                       placeholder="Contoh: Manager HR"
                       class="w-full border border-gray-300 p-3 rounded-lg 
                              focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
            </div>

            <!-- Departemen -->
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">
                    Departemen
                </label>

                <select name="department_id"
                        class="w-full border border-gray-300 p-3 rounded-lg 
                               focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                    
                    <option value="">-- Pilih Departemen --</option>

                    @foreach($department as $dept)
                        <option value="{{ $dept['id'] }}"
                            {{ old('department_id') == $dept['id'] ? 'selected' : '' }}>
                            {{ $dept['nama_department'] }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- Buttons -->
            <div class="flex justify-between items-center">
                
                <a href="{{ route('positions.index') }}"
                   class="text-gray-500 hover:text-gray-700">
                    ← Kembali
                </a>

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow transition">
                    Simpan Jabatan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection