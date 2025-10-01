@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">Selamat Datang 🎉</h2>
    <p class="text-gray-600">
        Halo, <span class="font-bold text-cyan-600">{{ Auth::user()->name }}</span>!  
        Ini adalah halaman dashboard aplikasi kamu.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
        <!-- Card 1 -->
        <div class="bg-cyan-500 text-white rounded-lg p-4 shadow hover:shadow-lg transition">
            <h3 class="text-lg font-semibold">Users</h3>
            <p class="text-2xl font-bold mt-2">{{ \App\Models\User::count() }}</p>
        </div>

        <!-- Card 2 -->
        <div class="bg-emerald-500 text-white rounded-lg p-4 shadow hover:shadow-lg transition">
            <h3 class="text-lg font-semibold">Computers</h3>
            <p class="text-2xl font-bold mt-2">{{ \App\Models\Computer::count() }}</p>
        </div>

        <!-- Card 3 -->
        <div class="bg-indigo-500 text-white rounded-lg p-4 shadow hover:shadow-lg transition">
            <h3 class="text-lg font-semibold">Pesan</h3>
            <p class="text-2xl font-bold mt-2">0</p>
        </div>
    </div>
</div>
@endsection
