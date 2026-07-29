@extends('layouts.guide')

@section('title', 'Panduan Pengaturan')

@section('content')
<div class="prose max-w-none">
    <h1 class="text-2xl font-bold text-gray-800 mb-4 font-jakarta">Pengaturan</h1>
    <p class="text-gray-600">
        Halaman ini berisi panduan untuk mengelola pengaturan akun, API key global, nomor WhatsApp,
        dan sesi login Anda.
    </p>

    <!-- 4.1 Mengakses Halaman -->
    <section id="pengaturan-access" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Mengakses Halaman</h2>
        <p class="text-gray-600 mb-4">
            Anda dapat mengakses halaman pengaturan melalui ikon <strong>gear</strong>
            (<x-heroicon-o-cog-6-tooth class="w-4 h-4 inline text-gray-500" />)
            atau dengan mengklik <strong>bilah profil</strong> di bagian kanan atas header admin.
        </p>
        <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
            <p class="text-sm text-blue-700">
                <strong>Tips:</strong> Pastikan Anda sudah login sebagai admin untuk dapat mengubah pengaturan.
            </p>
        </div>
    </section>

    <!-- 4.2 API Key Global -->
    <section id="pengaturan-api" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">API Key Global</h2>
        <div class="mb-6 border border-gray-200 rounded-lg overflow-hidden">
            <img src="{{ asset('images/guide-pengaturan-1.png') }}"
                alt="Preview halaman destinasi wisata"
                class="w-full h-auto object-contain">
        </div>
        <p class="text-gray-600 mb-4">
            <strong>API Key Global</strong> adalah kunci keamanan yang digunakan di seluruh ekosistem AdminWisata.
            Key ini memastikan bahwa hanya perangkat yang terverifikasi yang dapat berkomunikasi dengan server.
            Key terdiri dari <strong>24 karakter acak</strong> dan wajib dibagikan kepada pengguna
            <strong>AW Ticket Scanner</strong> (aplikasi mobile untuk staff).
        </p>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Melihat API Key</h3>
        <p class="text-gray-600 mb-4">
            Di bagian <strong>API Key Global</strong> Anda akan melihat nilai key yang disamarkan (berupa titik‑titik).
            Untuk melihat nilai sebenarnya, klik ikon <strong>mata</strong>
            (<x-heroicon-o-eye class="w-4 h-4 inline text-gray-500" />) di sampingnya.
        </p>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Merotasi API Key</h3>
        <p class="text-gray-600 mb-4">
            Jika Anda perlu mengganti API Key, klik tombol <strong>Rotate Key</strong>.
            Sistem akan menghasilkan key baru secara otomatis.
        </p>
        <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-4">
            <p class="text-sm text-red-700">
                <strong>Peringatan:</strong> Setelah key di‑rotate, <strong>key lama langsung tidak berfungsi</strong>.
                Anda harus segera membagikan key baru kepada semua pengguna AW Ticket Scanner.
            </p>
        </div>
    </section>

    <!-- 4.3 Nomor WhatsApp -->
    <section id="pengaturan-wa" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Nomor WhatsApp</h2>
        <div class="mb-6 border border-gray-200 rounded-lg overflow-hidden">
            <img src="{{ asset('images/guide-pengaturan-2.png') }}"
                alt="Preview halaman destinasi wisata"
                class="w-full h-auto object-contain">
        </div>
        <p class="text-gray-600 mb-4">
            Nomor WhatsApp yang tersimpan akan digunakan sebagai tujuan pesan template setelah pelanggan
            memesan tiket melalui halaman penjualan (Sales Page). Pastikan nomor selalu aktif dan dapat dihubungi.
        </p>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Mengubah Nomor WhatsApp</h3>
        <ol class="list-decimal list-inside text-gray-600 space-y-1 mb-4">
            <li>Klik tombol <strong>Ubah Nomor</strong> pada bagian Nomor WhatsApp.</li>
            <li>Field nomor akan berubah menjadi mode edit. Masukkan nomor dengan format <strong>62xxxx</strong> (contoh: 6281234567890).</li>
            <li>Klik <strong>Simpan</strong> untuk menyimpan perubahan, atau <strong>Batal</strong> untuk kembali ke mode normal.</li>
        </ol>
    </section>

    <!-- 4.4 Informasi Profil -->
    <section id="pengaturan-profil" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Informasi Profil</h2>
        <div class="mb-6 border border-gray-200 rounded-lg overflow-hidden">
            <img src="{{ asset('images/guide-pengaturan-3.png') }}"
                alt="Preview halaman destinasi wisata"
                class="w-full h-auto object-contain">
        </div>
        <p class="text-gray-600 mb-4">
            Bagian ini menampilkan data akun yang sedang login, meliputi:
        </p>
        <ul class="list-disc list-inside text-gray-600 space-y-1 mb-4">
            <li>Tanggal dibuat (akun)</li>
            <li>Email login</li>
            <li>Nama pengguna</li>
            <li>Nomor telepon</li>
        </ul>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Mengubah Profil</h3>
        <p class="text-gray-600 mb-4">
            Anda hanya dapat mengubah <strong>nama pengguna</strong> dan <strong>nomor telepon</strong>.
        </p>
        <ol class="list-decimal list-inside text-gray-600 space-y-1 mb-4">
            <li>Klik tombol <strong>Edit Profil</strong>.</li>
            <li>Field nama pengguna dan nomor telepon akan berubah menjadi mode edit.</li>
            <li>Lakukan perubahan yang diperlukan.</li>
            <li>Klik <strong>Simpan Perubahan</strong> untuk menyimpan, atau <strong>Batal</strong> untuk kembali.</li>
        </ol>
    </section>

    <!-- 4.5 Logout -->
    <section id="pengaturan-logout" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Logout</h2>
        <p class="text-gray-600 mb-4">
            Gunakan fitur ini untuk keluar dan menghapus sesi login Anda.
        </p>
        <ol class="list-decimal list-inside text-gray-600 space-y-1">
            <li>Scroll ke bagian paling bawah halaman Pengaturan.</li>
            <li>Klik tombol <strong>Logout</strong>.</li>
            <li>Konfirmasi tindakan pada dialog yang muncul.</li>
            <li>Anda akan keluar dari aplikasi dan perlu login ulang untuk mengakses kembali.</li>
        </ol>
    </section>
</div>
@endsection