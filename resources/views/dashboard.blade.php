@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-8">
    Dashboard Overview
</h1>

<div class="grid md:grid-cols-3 gap-6">

    <!-- Card Employee -->
    <div class="bg-white rounded-2xl shadow-sm p-6 hover:shadow-md transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500">Total Karyawan</p>
                <h2 class="text-3xl font-bold text-indigo-600 mt-2">
                    {{ $employee }}
                </h2>
            </div>
            <div class="bg-indigo-100 p-3 rounded-xl">
                👨‍💼
            </div>
        </div>
    </div>

    <!-- Card Department -->
    <div class="bg-white rounded-2xl shadow-sm p-6 hover:shadow-md transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500">Total Departemen</p>
                <h2 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $department }}
                </h2>
            </div>
            <div class="bg-green-100 p-3 rounded-xl">
                🏢
            </div>
        </div>
    </div>

    <!-- Card Position -->
    <div class="bg-white rounded-2xl shadow-sm p-6 hover:shadow-md transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500">Total Jabatan</p>
                <h2 class="text-3xl font-bold text-pink-600 mt-2">
                    {{ $position }}
                </h2>
            </div>
            <div class="bg-pink-100 p-3 rounded-xl">
                💼
            </div>
        </div>
    </div>

</div>

@endsection