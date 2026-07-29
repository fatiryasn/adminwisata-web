@extends('layouts.guide')

@section('title', 'Ikhtisar Panduan')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-2 font-jakarta">Selamat Datang di Pusat Panduan</h2>
    <p class="text-gray-600 mb-8">Pelajari cara mengelola destinasi, tiket, afiliasi, dan lainnya.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- destinasi -->
        <a href="{{ route('admin.guide.destination') }}" class="block p-6 bg-white rounded-md border border-gray-200 shadow hover:shadow-md transition">
            <div class="flex items-center mb-3">
                <x-heroicon-o-map-pin class="w-6 h-6 text-secondary mr-2" />
                <h3 class="text-lg font-semibold text-gray-800 font-jakarta">Destinasi Wisata</h3>
            </div>
            <p class="text-sm text-gray-600">Menambah, mengedit, dan mengelola informasi destinasi serta pondok wisata.</p>
        </a>

        <!-- tiket -->
        <a href="{{ route('admin.guide.ticket') }}" class="block p-6 bg-white rounded-md border border-gray-200 shadow hover:shadow-md transition">
            <div class="flex items-center mb-3">
                <x-heroicon-o-ticket class="w-6 h-6 text-secondary mr-2" />
                <h3 class="text-lg font-semibold text-gray-800 font-jakarta">Tiket</h3>
            </div>
            <p class="text-sm text-gray-600">Melihat daftar pemesanan tiket, check-in, check-out, dan memperbarui status.</p>
        </a>

        <!-- afiliasi -->
        <a href="{{ route('admin.guide.affiliate') }}" class="block p-6 bg-white rounded-md border border-gray-200 shadow hover:shadow-md transition">
            <div class="flex items-center mb-3">
                <x-heroicon-o-user-group class="w-6 h-6 text-secondary mr-2" />
                <h3 class="text-lg font-semibold text-gray-800 font-jakarta">Afiliasi</h3>
            </div>
            <p class="text-sm text-gray-600">Memantau pendaftar program afiliasi dan total komisi yang dihasilkan.</p>
        </a>

        <!-- pengaturan -->
        <a href="{{ route('admin.guide.setting') }}" class="block p-6 bg-white rounded-md border border-gray-200 shadow hover:shadow-md transition">
            <div class="flex items-center mb-3">
                <x-heroicon-o-question-mark-circle class="w-6 h-6 text-secondary mr-2" />
                <h3 class="text-lg font-semibold text-gray-800 font-jakarta">Pengaturan</h3>
            </div>
            <p class="text-sm text-gray-600">Gunakan pengaturan untuk konfigurasi dasar.</p>
        </a>
    </div>
</div>
@endsection