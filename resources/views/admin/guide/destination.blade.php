@extends('layouts.guide')

@section('title', 'Panduan Destinasi Wisata')

@section('content')
<div class="prose max-w-none">
    <h1 class="text-2xl font-bold text-gray-800 mb-4 font-jakarta">Destinasi Wisata</h1>
    <p class="text-gray-600">
        Halaman ini berisi panduan lengkap untuk mengelola destinasi wisata melalui panel admin.
        Anda dapat menambahkan, melihat detail, mengubah, dan menghapus destinasi wisata, serta mengelola pondok wisata yang terkait.
    </p>

    <!-- 2.1 Atribut Destinasi Wisata -->
    <section id="attributes" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Atribut Destinasi Wisata</h2>
        <p class="text-gray-600 mb-4">Setiap destinasi memiliki data berikut yang dapat dikelola melalui panel admin.</p>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-600 rounded-lg">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Atribut</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Tipe</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Wajib / Opsional</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Nama</td>
                        <td class="px-4 py-2 text-sm">String (maks 200)</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Wajib</span>
                        </td>
                        <td class="px-4 py-2 text-sm">Nama resmi destinasi wisata</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Slug</td>
                        <td class="px-4 py-2 text-sm">String (otomatis)</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Otomatis</span>
                        </td>
                        <td class="px-4 py-2 text-sm">URL‑friendly identifier, dibuat dari nama</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Deskripsi</td>
                        <td class="px-4 py-2 text-sm">Teks panjang</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Opsional</span>
                        </td>
                        <td class="px-4 py-2 text-sm">Informasi lengkap tentang destinasi</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Status</td>
                        <td class="px-4 py-2 text-sm">Enum (active / inactive)</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Wajib</span>
                        </td>
                        <td class="px-4 py-2 text-sm">Menentukan apakah destinasi tampil di publik</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Alamat</td>
                        <td class="px-4 py-2 text-sm">Teks</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Opsional</span>
                        </td>
                        <td class="px-4 py-2 text-sm">Alamat lengkap destinasi</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Latitude</td>
                        <td class="px-4 py-2 text-sm">Decimal (11,8)</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Opsional</span>
                        </td>
                        <td class="px-4 py-2 text-sm">Koordinat lintang</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Longitude</td>
                        <td class="px-4 py-2 text-sm">Decimal (11,8)</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Opsional</span>
                        </td>
                        <td class="px-4 py-2 text-sm">Koordinat bujur</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Thumbnail</td>
                        <td class="px-4 py-2 text-sm">File (gambar)</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Opsional</span>
                        </td>
                        <td class="px-4 py-2 text-sm">Foto utama destinasi</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Tanggal Dibuat</td>
                        <td class="px-4 py-2 text-sm">Timestamp (otomatis)</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Otomatis</span>
                        </td>
                        <td class="px-4 py-2 text-sm">Dicatat otomatis oleh sistem</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Terakhir Diperbarui</td>
                        <td class="px-4 py-2 text-sm">Timestamp (otomatis)</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Otomatis</span>
                        </td>
                        <td class="px-4 py-2 text-sm">Diperbarui otomatis saat data diubah</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- pondok -->
        <h3 class="font-semibold text-gray-800 mt-8 mb-3 font-jakarta">Pondok Wisata</h3>
        <p class="text-gray-600 mb-4">Setiap destinasi dapat memiliki banyak pondok (bersifat opsional). Berikut atribut yang dimiliki pondok.</p>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-600 rounded-lg">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Atribut</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Tipe</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Wajib / Opsional</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Nama</td>
                        <td class="px-4 py-2 text-sm">String (maks 200)</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Wajib</span>
                        </td>
                        <td class="px-4 py-2 text-sm">Nama pondok wisata</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Deskripsi</td>
                        <td class="px-4 py-2 text-sm">Teks panjang</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Opsional</span>
                        </td>
                        <td class="px-4 py-2 text-sm">Informasi tambahan pondok</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Harga</td>
                        <td class="px-4 py-2 text-sm">Decimal (15,2)</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Wajib</span>
                        </td>
                        <td class="px-4 py-2 text-sm">Harga sewa pondok</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Tanggal Dibuat</td>
                        <td class="px-4 py-2 text-sm">Timestamp (otomatis)</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Otomatis</span>
                        </td>
                        <td class="px-4 py-2 text-sm">Dicatat otomatis oleh sistem</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Terakhir Diperbarui</td>
                        <td class="px-4 py-2 text-sm">Timestamp (otomatis)</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Otomatis</span>
                        </td>
                        <td class="px-4 py-2 text-sm">Diperbarui otomatis saat data diubah</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- 2.2 Halaman Destinasi Wisata -->
    <section id="page" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Halaman Destinasi Wisata</h2>

        {{-- Page preview placeholder --}}
        <div class="mb-6 border border-gray-200 rounded-lg overflow-hidden">
            <img src="{{ asset('images/guide-destinasi-1.png') }}"
                alt="Preview halaman destinasi wisata"
                class="w-full h-auto object-contain">
        </div>

        <p class="text-gray-600 mb-4">
            Halaman <strong>Destinasi Wisata</strong> menampilkan seluruh destinasi yang terdaftar dalam sistem.
            Di bagian atas terdapat tiga <strong>kartu statistik</strong> untuk ringkasan data:
        </p>
        <ul class="list-disc list-inside text-gray-600 space-y-1 mb-4">
            <li><strong>Total Destinasi</strong> – jumlah keseluruhan destinasi</li>
            <li><strong>Destinasi Aktif</strong> – destinasi dengan status <em>active</em></li>
            <li><strong>Destinasi Inaktif</strong> – destinasi dengan status <em>inactive</em></li>
        </ul>

        <p class="text-gray-600 mb-4">
            Tepat di bawah kartu terdapat <strong>toolbar</strong> yang memudahkan pencarian dan penyortiran data:
        </p>
        <ul class="list-disc list-inside text-gray-600 space-y-1 mb-4">
            <li><strong>Search</strong> – mencari destinasi berdasarkan nama</li>
            <li><strong>Sort</strong> – mengurutkan berdasarkan nama atau waktu dibuat (terbaru/terlama)</li>
            <li><strong>Limit</strong> – mengatur jumlah data per halaman (30, 50, 80)</li>
            <li><strong>Tombol Tambah Destinasi</strong> – Klik untuk pergi ke halaman form tambah destinasi</li>
        </ul>

        <p class="text-gray-600 mb-4">
            Daftar destinasi ditampilkan dalam <strong>tabel</strong> dengan kolom sebagai berikut:
        </p>
        <ul class="list-disc list-inside text-gray-600 space-y-1">
            <li><strong>Nama</strong> – nama destinasi beserta slug‑nya</li>
            <li><strong>Thumbnail</strong> – gambar kecil destinasi (jika tersedia)</li>
            <li><strong>Lokasi</strong> – alamat atau koordinat singkat</li>
            <li><strong>Status</strong> – menandakan apakah destinasi aktif atau tidak</li>
            <li><strong>Tanggal Dibuat</strong> – waktu pertama kali destinasi didaftarkan</li>
        </ul>
    </section>

    <!-- 2.3 Menambahkan Destinasi Wisata -->
    <section id="create" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Menambahkan Destinasi Wisata</h2>

        <div class="mb-6 border border-gray-200 rounded-lg overflow-hidden">
            <img src="{{ asset('images/guide-destinasi-2.png') }}"
                alt="Preview halaman destinasi wisata"
                class="w-full h-auto object-contain">
        </div>

        {{-- Single‑destination disclaimer --}}
        <div class="bg-amber-50 border-l-4 border-amber-400 p-4 mb-6">
            <p class="text-sm text-amber-800">
                <strong>Penting:</strong> Saat ini sistem hanya mendukung <strong>satu destinasi</strong> yang dapat didaftarkan.
                Jika Anda membutuhkan lebih dari satu destinasi, hubungi administrator untuk penyesuaian lebih lanjut.
            </p>
        </div>

        <p class="text-gray-600 mb-4">
            Halaman <strong>Tambah Destinasi</strong> digunakan untuk mendaftarkan destinasi baru ke dalam sistem.
        </p>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Mengakses Halaman</h3>
        <ul class="list-disc list-inside text-gray-600 space-y-1 mb-4">
            <li>Klik tombol <strong>Tambah</strong> di halaman daftar destinasi wisata.</li>
            <li>Atau gunakan tombol <strong>Tambah Destinasi</strong> di bagian <strong>Aksi Cepat</strong> pada sidebar.</li>
        </ul>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Formulir Tambah Destinasi</h3>
        <p class="text-gray-600 mb-4">
            Isilah data yang diminta. Bidang dengan tanda <span class="text-red-500 font-bold">*</span> (asterisk merah) <strong>wajib</strong> diisi.
            Bidang tanpa tanda tersebut bersifat <strong>opsional</strong> dan dapat dikosongkan.
        </p>

        <div class="overflow-x-auto mb-4">
            <table class="min-w-full bg-white border rounded-lg">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Field</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Wajib</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Nama Destinasi</td>
                        <td class="px-4 py-2 text-sm text-red-500 font-bold">*</td>
                        <td class="px-4 py-2 text-sm">Nama resmi destinasi (maks 200 karakter)</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Deskripsi</td>
                        <td class="px-4 py-2 text-sm text-gray-400">—</td>
                        <td class="px-4 py-2 text-sm">Informasi lengkap tentang destinasi</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Alamat</td>
                        <td class="px-4 py-2 text-sm text-gray-400">—</td>
                        <td class="px-4 py-2 text-sm">Alamat lengkap destinasi</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Latitude</td>
                        <td class="px-4 py-2 text-sm text-gray-400">—</td>
                        <td class="px-4 py-2 text-sm">Koordinat lintang (format desimal)</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Longitude</td>
                        <td class="px-4 py-2 text-sm text-gray-400">—</td>
                        <td class="px-4 py-2 text-sm">Koordinat bujur (format desimal)</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Status</td>
                        <td class="px-4 py-2 text-sm text-red-500 font-bold">*</td>
                        <td class="px-4 py-2 text-sm">Pilih <em>Active</em> agar destinasi langsung tampil di publik</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Thumbnail</td>
                        <td class="px-4 py-2 text-sm text-gray-400">—</td>
                        <td class="px-4 py-2 text-sm">Unggah foto utama destinasi</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Pondok</td>
                        <td class="px-4 py-2 text-sm text-gray-400">—</td>
                        <td class="px-4 py-2 text-sm">Tambahkan pondok-pondok yang terdapat pada destinasi</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
            <p class="text-sm text-blue-800">
                <strong>Tentang Pondok:</strong> Jika destinasi memiliki setidaknya <strong>satu pondok</strong>,
                halaman pembelian tiket (step 3) akan menampilkan pilihan pondok.
                <br>Biarkan daftar pondok kosong jika Anda ingin step 3 tetap menampilkan
                <strong>field detail pesanan</strong> (tanpa pilihan pondok).
            </p>
        </div>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Tombol Aksi</h3>
        <ul class="list-disc list-inside text-gray-600 space-y-1 mb-4">
            <li><strong>Tambah Destinasi</strong> – menyimpan data dan menambahkan destinasi baru.</li>
            <li><strong>Clear</strong> – mengosongkan seluruh formulir tanpa menyimpan.</li>
        </ul>

        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mt-4">
            <p class="text-sm text-blue-700">
                <strong>Tips:</strong> Nama destinasi akan otomatis menghasilkan slug untuk URL. Pastikan nama cukup unik.
            </p>
        </div>
    </section>

    <!-- 2.4 Melihat Detail Destinasi Wisata -->
    <section id="detail" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Melihat Detail Destinasi Wisata</h2>

        <div class="mb-6 border border-gray-200 rounded-lg overflow-hidden">
            <img src="{{ asset('images/guide-destinasi-3.png') }}"
                alt="Preview halaman destinasi wisata"
                class="w-full h-auto object-contain">
        </div>

        <p class="text-gray-600 mb-4">
            Halaman <strong>Detail Destinasi</strong> digunakan untuk melihat seluruh data destinasi secara mendetail,
            serta melakukan operasi <strong>edit</strong> atau <strong>hapus</strong>.
        </p>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Mengakses Halaman</h3>
        <p class="text-gray-600 mb-4">
            Klik pada salah satu baris data destinasi di dalam tabel destinasi wisata.
        </p>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Tab 1: Info Dasar</h3>
        <p class="text-gray-600 mb-4">
            Menampilkan informasi dasar destinasi yang telah diisikan, antara lain:
        </p>
        <ul class="list-disc list-inside text-gray-600 space-y-1 mb-4">
            <li>Nama Destinasi</li>
            <li>Slug (URL identifier, dibuat otomatis dari nama)</li>
            <li>Deskripsi</li>
            <li>Alamat</li>
            <li>Latitude & Longitude</li>
            <li>Status (Active / Inactive)</li>
            <li>Thumbnail (gambar utama)</li>
            <li>Tanggal Dibuat</li>
            <li>Terakhir Diperbarui</li>
        </ul>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Tab 2: Pondok</h3>
        <p class="text-gray-600 mb-4">
            Berisi daftar pondok yang sudah ditambahkan pada destinasi ini.
            Anda dapat mengelola pondok langsung dari tab ini:
        </p>
        <ul class="list-disc list-inside text-gray-600 space-y-1 mb-4">
            <li><strong>Menambah pondok baru</strong> – isi <strong>Nama Pondok</strong> (wajib <span class="text-red-500">*</span>), Deskripsi (opsional), dan Harga (wajib).</li>
            <li><strong>Menghapus pondok</strong> – klik ikon hapus pada pondok yang ingin dihapus.</li>
        </ul>

        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mt-4">
            <p class="text-sm text-blue-700">
                <strong>Tips:</strong> Perubahan pada data pondok akan langsung tersimpan tanpa perlu menyimpan ulang seluruh halaman.
            </p>
        </div>
    </section>

    <!-- 2.5 Mengubah Data Destinasi Wisata -->
    <section id="edit" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Mengubah Data Destinasi Wisata</h2>

        <p class="text-gray-600 mb-4">
            Perubahan data destinasi dilakukan melalui halaman detail, tepatnya pada <strong>Tab 1: Info Dasar</strong>.
        </p>

        <ol class="list-decimal list-inside text-gray-600 space-y-2 mb-4">
            <li>Pada Tab <strong>Info Dasar</strong>, scroll ke bagian bawah halaman.</li>
            <li>Klik tombol <strong>Edit Destinasi</strong>.</li>
            <li>Setelah tombol diklik, seluruh data destinasi akan berubah menjadi <strong>mode edit</strong> (field dapat diubah).</li>
            <li>Lakukan perubahan yang diperlukan pada field yang tersedia.</li>
            <li>
                Setelah selesai, klik <strong>Simpan Perubahan</strong> untuk menyimpan data,
                atau klik <strong>Batal</strong> untuk menutup mode edit tanpa menyimpan.
            </li>
        </ol>

        <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
            <p class="text-sm text-blue-700">
                <strong>Tips:</strong> Selama mode edit aktif, Anda dapat mengubah semua field termasuk mengunggah thumbnail baru.
            </p>
        </div>
    </section>

    <!-- 2.6 Menghapus Destinasi Wisata -->
    <section id="delete" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Menghapus Destinasi Wisata</h2>

        <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-4">
            <p class="text-sm text-red-700">
                <strong>Peringatan Keras:</strong> <strong>Jika tidak ada satupun destinasi yang tersisa</strong>, halaman penjualan (sales page)
                akan <strong>lumpuh total</strong> dan tidak dapat digunakan oleh pelanggan.
            </p>
        </div>

        <ol class="list-decimal list-inside text-gray-600 space-y-2">
            <li>Pada Tab <strong>Info Dasar</strong>, scroll ke bagian bawah halaman.</li>
            <li>Klik tombol <strong>Hapus Destinasi</strong>.</li>
            <li>Baca kembali peringatan yang muncul pada dialog konfirmasi.</li>
            <li>Jika Anda yakin, klik tombol konfirmasi penghapusan. Destinasi akan dihapus.</li>
        </ol>
    </section>
</div>
@endsection