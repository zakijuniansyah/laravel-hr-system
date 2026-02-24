@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">
                Edit Karyawan
            </h1>
            <p class="text-gray-500 text-sm mt-1">
                Perbarui informasi data karyawan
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
        <form action="{{ route('employees.update', $employee['id']) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Nama -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        Nama
                    </label>
                    <input type="text"
                           name="nama"
                           value="{{ old('nama', $employee['nama']) }}"
                           class="w-full border border-gray-300 p-3 rounded-lg
                                  focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        Email
                    </label>
                    <input type="email"
                           name="email"
                           value="{{ old('email', $employee['email']) }}"
                           class="w-full border border-gray-300 p-3 rounded-lg
                                  focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>

                <!-- No HP -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        No HP
                    </label>
                    <input type="text"
                           name="no_hp"
                           value="{{ old('no_hp', $employee['no_hp']) }}"
                           class="w-full border border-gray-300 p-3 rounded-lg
                                  focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>

                <!-- Tanggal Masuk -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        Tanggal Masuk
                    </label>
                    <input type="date"
                           name="tanggal_masuk"
                           value="{{ old('tanggal_masuk', $employee['tanggal_masuk']) }}"
                           class="w-full border border-gray-300 p-3 rounded-lg
                                  focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>

                <!-- Departemen -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        Departemen
                    </label>
                    <select name="department_id"
                            class="w-full border border-gray-300 p-3 rounded-lg
                                   focus:ring-2 focus:ring-blue-500 focus:outline-none transition">

                        <option value="">-- Pilih Departemen --</option>

                        @foreach($department as $dept)
                            <option value="{{ $dept['id'] }}"
                                {{ old('department_id', $employee['department_id']) == $dept['id'] ? 'selected' : '' }}>
                                {{ $dept['nama_department'] }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- Jabatan -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        Jabatan
                    </label>
                    <select name="position_id"
                            class="w-full border border-gray-300 p-3 rounded-lg
                                   focus:ring-2 focus:ring-blue-500 focus:outline-none transition">

                        <option value="">-- Pilih Jabatan --</option>

                        @foreach($position as $pos)
                            <option value="{{ $pos['id'] }}"
                                {{ old('position_id', $employee['position_id']) == $pos['id'] ? 'selected' : '' }}>
                                {{ $pos['nama_jabatan'] }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>

            <!-- Buttons -->
            <div class="flex justify-between items-center mt-8">

                <a href="{{ route('employees.index') }}"
                   class="text-gray-500 hover:text-gray-700">
                    ← Kembali
                </a>

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow transition">
                    Update Karyawan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection