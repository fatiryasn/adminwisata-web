@extends('layouts.guide')

@section('title', 'Panduan Tiket')

@section('content')
<div class="prose max-w-none">
    <h1 class="text-2xl font-bold text-gray-800 mb-4 font-jakarta">Tiket</h1>
    <p class="text-gray-600">
        Halaman ini berisi panduan lengkap untuk mengelola tiket melalui panel admin.
        Anda dapat melihat daftar tiket, mengubah status, mengekspor data, dan melacak riwayat perubahan.
    </p>

    <!-- 3.1 Atribut Tiket -->
    <section id="ticket-attributes" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Atribut Tiket</h2>
        <p class="text-gray-600 mb-4">Setiap tiket yang masuk ke sistem memiliki data berikut.</p>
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
                        <td class="px-4 py-2 text-sm font-medium">Kode</td>
                        <td class="px-4 py-2 text-sm">String (otomatis)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Otomatis</span></td>
                        <td class="px-4 py-2 text-sm">Kode unik tiket (format TKT-XXXXXXXX)</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Destinasi</td>
                        <td class="px-4 py-2 text-sm">Relasi ke Destinasi</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Wajib</span></td>
                        <td class="px-4 py-2 text-sm">Nama & alamat destinasi yang dipilih</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Pondok</td>
                        <td class="px-4 py-2 text-sm">Relasi ke Cottage (opsional)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Opsional</span></td>
                        <td class="px-4 py-2 text-sm">Pondok yang dipilih (jika tersedia)</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Nama Pelanggan</td>
                        <td class="px-4 py-2 text-sm">String (maks 100)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Wajib</span></td>
                        <td class="px-4 py-2 text-sm">Nama lengkap pemesan</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">No. Telp</td>
                        <td class="px-4 py-2 text-sm">String (maks 20)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Wajib</span></td>
                        <td class="px-4 py-2 text-sm">Nomor telepon / WhatsApp pelanggan</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Email</td>
                        <td class="px-4 py-2 text-sm">String (maks 150)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Opsional</span></td>
                        <td class="px-4 py-2 text-sm">Alamat email pelanggan</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Detail Pesanan</td>
                        <td class="px-4 py-2 text-sm">Teks (maks 4000)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Wajib*</span></td>
                        <td class="px-4 py-2 text-sm">Wajib diisi jika destinasi tidak memiliki pondok</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Tgl Kedatangan</td>
                        <td class="px-4 py-2 text-sm">Date</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Wajib</span></td>
                        <td class="px-4 py-2 text-sm">Tanggal rencana kedatangan</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Tgl Kepulangan</td>
                        <td class="px-4 py-2 text-sm">Date</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Wajib</span></td>
                        <td class="px-4 py-2 text-sm">Tanggal rencana kepulangan</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Sumber Referensi</td>
                        <td class="px-4 py-2 text-sm">String (maks 255)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Opsional</span></td>
                        <td class="px-4 py-2 text-sm">Dari mana pelanggan mengetahui destinasi</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Harga Tiket</td>
                        <td class="px-4 py-2 text-sm">Decimal (15,2)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Opsional</span></td>
                        <td class="px-4 py-2 text-sm">Harga pondok (otomatis dari pondok terpilih)</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Status Pembayaran</td>
                        <td class="px-4 py-2 text-sm">Enum (pending, paid, failed, refunded)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Wajib</span></td>
                        <td class="px-4 py-2 text-sm">Status pembayaran tiket</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Status Tiket</td>
                        <td class="px-4 py-2 text-sm">Enum (booked, active, checked_out, cancelled, expired)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Wajib</span></td>
                        <td class="px-4 py-2 text-sm">Status penggunaan tiket</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Verifikasi Pembayaran</td>
                        <td class="px-4 py-2 text-sm">Timestamp (otomatis)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Otomatis</span></td>
                        <td class="px-4 py-2 text-sm">Waktu admin memverifikasi pembayaran</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Waktu Check‑in</td>
                        <td class="px-4 py-2 text-sm">Timestamp (otomatis)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Otomatis</span></td>
                        <td class="px-4 py-2 text-sm">Waktu pelanggan tiba di lokasi</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Waktu Check‑out</td>
                        <td class="px-4 py-2 text-sm">Timestamp (otomatis)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Otomatis</span></td>
                        <td class="px-4 py-2 text-sm">Waktu pelanggan meninggalkan lokasi</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Catatan</td>
                        <td class="px-4 py-2 text-sm">Teks</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Opsional</span></td>
                        <td class="px-4 py-2 text-sm">Catatan internal admin</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Tanggal Dibuat</td>
                        <td class="px-4 py-2 text-sm">Timestamp (otomatis)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Otomatis</span></td>
                        <td class="px-4 py-2 text-sm">Dicatat otomatis oleh sistem</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Terakhir Diperbarui</td>
                        <td class="px-4 py-2 text-sm">Timestamp (otomatis)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Otomatis</span></td>
                        <td class="px-4 py-2 text-sm">Diperbarui otomatis saat data diubah</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Ticket Logs -->
        <h3 class="font-semibold text-gray-800 mt-8 mb-3 font-jakarta">Log Tiket</h3>
        <p class="text-gray-600 mb-4">Setiap perubahan status pada tiket akan dicatat dalam log berikut.</p>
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
                        <td class="px-4 py-2 text-sm font-medium">Aksi</td>
                        <td class="px-4 py-2 text-sm">Teks (otomatis)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Otomatis</span></td>
                        <td class="px-4 py-2 text-sm">Deskripsi perubahan yang terjadi</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Perubahan</td>
                        <td class="px-4 py-2 text-sm">JSON (otomatis)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Otomatis</span></td>
                        <td class="px-4 py-2 text-sm">Data lama dan baru yang berubah</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm font-medium">Tanggal Dibuat</td>
                        <td class="px-4 py-2 text-sm">Timestamp (otomatis)</td>
                        <td class="px-4 py-2 text-sm"><span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Otomatis</span></td>
                        <td class="px-4 py-2 text-sm">Waktu log tercatat</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- 3.2 Status Tiket -->
    <section id="ticket-status-cycle" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Status Tiket</h2>
        <p class="text-gray-600 mb-6">
            Status tiket dan pembayaran saling berkaitan dan mengikuti alur tertentu.
            Berikut adalah penjelasan setiap status yang digunakan dalam sistem.
        </p>

        {{-- Payment Status --}}
        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Status Pembayaran</h3>
        <p class="text-gray-600 mb-4">
            Status pembayaran digunakan untuk menandai kondisi pembayaran sebuah tiket.
            Terdapat <strong>4 status</strong> yang digunakan:
        </p>
        <ul class="space-y-3 text-gray-600 mb-6">
            <li class="flex items-start gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 uppercase whitespace-nowrap mt-0.5">pending</span>
                <span>Status pembayaran masih menunggu. Pelanggan perlu melakukan pembayaran.</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 uppercase whitespace-nowrap mt-0.5">paid</span>
                <span>Pembayaran lunas dan berhasil. Tiket dianggap sah dan dapat digunakan.</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 uppercase whitespace-nowrap mt-0.5">failed</span>
                <span>Pembayaran gagal atau digagalkan oleh admin. Dapat terjadi jika admin menandai tiket sebagai gagal karena alasan tertentu, atau jika batas waktu pembayaran habis.</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800 uppercase whitespace-nowrap mt-0.5">refunded</span>
                <span>Uang dikembalikan kepada pelanggan. Terjadi ketika pengembalian dana diproses <strong>setelah</strong> pembayaran lunas dan status tiket masih <em>booked</em> (belum <em>active</em>).</span>
            </li>
        </ul>

        {{-- Ticket Status --}}
        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Status Tiket</h3>
        <p class="text-gray-600 mb-4">
            Status tiket menunjukkan validitas dan tahap penggunaan tiket.
            Terdapat <strong>5 status</strong> yang digunakan:
        </p>
        <ul class="space-y-3 text-gray-600 mb-6">
            <li class="flex items-start gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 uppercase whitespace-nowrap mt-0.5">booked</span>
                <span>Status awal setelah formulir pemesanan dikirim. Tiket sudah dipesan dan menunggu pembayaran.</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 uppercase whitespace-nowrap mt-0.5">active</span>
                <span>Pelanggan sudah check‑in dan sedang menggunakan tiket di lokasi wisata. Hanya dapat menjadi <em>active</em> jika status pembayaran <strong>paid</strong>.</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-orange-100 text-orange-800 uppercase whitespace-nowrap mt-0.5">checked_out</span>
                <span>Pelanggan telah selesai berkunjung dan meninggalkan destinasi. Status ini hanya bisa dicapai dari status <em>active</em>.</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 uppercase whitespace-nowrap mt-0.5">cancelled</span>
                <span>Tiket dibatalkan. Pembatalan hanya dapat dilakukan saat tiket masih <em>booked</em> dan pembayaran belum <em>paid</em>. Biasanya diiringi dengan status pembayaran <em>failed</em> atau <em>refunded</em>.</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800 uppercase whitespace-nowrap mt-0.5">expired</span>
                <span><em>(Saat ini belum diimplementasikan sepenuhnya)</em> – Tiket kadaluarsa karena melewati batas waktu tunggu pembayaran (mis. 24 jam). Status pembayaran otomatis menjadi <em>failed</em>.</span>
            </li>
        </ul>

        <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
            <p class="text-sm text-blue-700">
                <strong>Ringkasan alur ideal:</strong>
                <span class="font-medium">booked + pending</span> → (bayar) →
                <span class="font-medium">booked + paid</span> → (check‑in) →
                <span class="font-medium">active + paid</span> → (check‑out) →
                <span class="font-medium">checked_out + paid</span>.
            </p>
        </div>
    </section>

    <!-- 3.3 Halaman Tiket -->
    <section id="ticket-table" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Halaman Tiket</h2>

        {{-- Page preview placeholder --}}
        <div class="mb-6 border border-gray-200 rounded-lg overflow-hidden">
            <img src="{{ asset('images/guide-tiket-1.png') }}"
                alt="Preview halaman destinasi wisata"
                class="w-full h-auto object-contain">
        </div>

        <p class="text-gray-600 mb-4">
            Halaman <strong>Tiket</strong> menampilkan seluruh tiket yang telah dipesan oleh pelanggan.
            Di bagian atas terdapat tiga <strong>kartu statistik</strong> untuk ringkasan data:
        </p>
        <ul class="list-disc list-inside text-gray-600 space-y-1 mb-4">
            <li><strong>Total Tiket</strong> – jumlah keseluruhan tiket</li>
            <li><strong>Tiket Aktif</strong> – tiket dengan status <em>active</em></li>
            <li><strong>Tiket Inaktif</strong> – tiket dengan status <em>checked_out</em>, <em>cancelled</em>, atau <em>expired</em></li>
        </ul>

        <p class="text-gray-600 mb-4">
            Tepat di bawah kartu terdapat <strong>toolbar</strong> yang memudahkan pencarian, penyortiran, dan ekspor data:
        </p>
        <ul class="list-disc list-inside text-gray-600 space-y-1 mb-4">
            <li><strong>Search</strong> – mencari tiket berdasarkan kode tiket, nama pelanggan, atau nomor telepon</li>
            <li><strong>Sort</strong> – mengurutkan berdasarkan waktu dibuat (terbaru/terlama)</li>
            <li><strong>Limit</strong> – mengatur jumlah data per halaman (30, 50, 80)</li>
            <li><strong>Ekspor CSV</strong> – mengunduh data tiket dalam format CSV (dijelaskan di bawah)</li>
        </ul>

        <p class="text-gray-600 mb-4">
            Daftar tiket ditampilkan dalam <strong>tabel</strong> dengan kolom sebagai berikut:
        </p>
        <ul class="list-disc list-inside text-gray-600 space-y-1">
            <li><strong>Kode</strong> – kode unik tiket</li>
            <li><strong>Pelanggan</strong> – nama dan nomor telepon pemesan</li>
            <li><strong>Destinasi</strong> – nama destinasi yang dipesan</li>
            <li><strong>Tgl Kunjungan</strong> – tanggal kedatangan dan kepulangan</li>
            <li><strong>Referral</strong> – sumber referensi & kode afiliasi (jika ada)</li>
            <li><strong>Status</strong> – status pembayaran & status tiket</li>
            <li><strong>Catatan</strong> – catatan internal admin</li>
            <li><strong>Tanggal Dibuat</strong> – waktu tiket dipesan</li>
        </ul>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta mt-8">Ekspor CSV</h3>
        <p class="text-gray-600 mb-4">
            Fitur <strong>Ekspor CSV</strong> memungkinkan Anda mengunduh data tiket untuk keperluan laporan atau backup.
            Saat tombol ditekan, akan muncul popup dengan dua opsi:
        </p>
        <ul class="list-disc list-inside text-gray-600 space-y-1 mb-4">
            <li>
                <strong>Ekspor berdasarkan kode</strong> – masukkan kode tiket spesifik pada input field.
                Jika tiket ditemukan, file CSV akan diunduh.
            </li>
            <li>
                <strong>Ekspor banyak tiket</strong> – pilih rentang tanggal (mulai & akhir) atau centang
                <em>Unduh semua data</em> untuk mengabaikan filter tanggal.
                Sistem akan mengecek jumlah data terlebih dahulu; jika kosong, akan muncul peringatan.
            </li>
        </ul>
        <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
            <p class="text-sm text-blue-700">
                <strong>Tips:</strong> File CSV dapat dibuka dengan Microsoft Excel atau Google Sheets.
            </p>
        </div>
    </section>

    <!-- 3.4 Melihat Detail Tiket -->
    <section id="ticket-detail" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Melihat Detail Tiket</h2>

        {{-- Page preview --}}
        <div class="mb-6 border border-gray-200 rounded-lg overflow-hidden">
            <img src="{{ asset('images/guide-tiket-2.png') }}"
                alt="Preview halaman detail tiket"
                class="w-full h-auto object-contain">
        </div>

        <p class="text-gray-600 mb-4">
            Halaman <strong>Detail Tiket</strong> digunakan untuk melihat seluruh data tiket secara mendetail,
            serta melakukan operasi seperti mengubah status, menambah catatan, dan mengunduh tiket.
        </p>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Mengakses Halaman</h3>
        <p class="text-gray-600 mb-4">
            Klik pada salah satu baris data tiket di dalam tabel tiket.
        </p>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Bagian-bagian Halaman Detail</h3>

        <ul class="space-y-4 text-gray-600 mb-6">
            <li class="flex items-start gap-2">
                <x-heroicon-o-bolt class="w-5 h-5 text-secondary mt-0.5 flex-shrink-0" />
                <div>
                    <strong>Action Buttons</strong> – Tombol aksi di bagian atas untuk melakukan operasi tertentu:
                    <em>Update Status</em>, <em>Check‑in</em>, <em>Check‑out</em>, dan <em>Download Tiket (PDF)</em>.
                </div>
            </li>
            <li class="flex items-start gap-2">
                <x-heroicon-o-information-circle class="w-5 h-5 text-secondary mt-0.5 flex-shrink-0" />
                <div>
                    <strong>Informasi Tiket</strong> – Kode tiket, waktu dibuat, dan terakhir diperbarui.
                </div>
            </li>
            <li class="flex items-start gap-2">
                <x-heroicon-o-tag class="w-5 h-5 text-secondary mt-0.5 flex-shrink-0" />
                <div>
                    <strong>Status Tiket</strong> – Menampilkan status pembayaran dan status tiket saat ini.
                </div>
            </li>
            <li class="flex items-start gap-2">
                <x-heroicon-o-clock class="w-5 h-5 text-secondary mt-0.5 flex-shrink-0" />
                <div>
                    <strong>Timeline</strong> – Tanggal & waktu verifikasi pembayaran, check‑in, dan check‑out.
                    Jika check‑in dan check‑out sudah tercatat, durasi kunjungan akan ditampilkan.
                </div>
            </li>
            <li class="flex items-start gap-2">
                <x-heroicon-o-user class="w-5 h-5 text-secondary mt-0.5 flex-shrink-0" />
                <div>
                    <strong>Pelanggan</strong> – Nama dan nomor telepon pemesan.
                </div>
            </li>
            <li class="flex items-start gap-2">
                <x-heroicon-o-map-pin class="w-5 h-5 text-secondary mt-0.5 flex-shrink-0" />
                <div>
                    <strong>Destinasi</strong> – Nama destinasi, alamat, harga tiket, dan detail pesanan pelanggan.
                </div>
            </li>
            <li class="flex items-start gap-2">
                <x-heroicon-o-calendar-days class="w-5 h-5 text-secondary mt-0.5 flex-shrink-0" />
                <div>
                    <strong>Tanggal Kunjungan</strong> – Tanggal kedatangan, kepulangan, dan total hari.
                </div>
            </li>
            <li class="flex items-start gap-2">
                <x-heroicon-o-share class="w-5 h-5 text-secondary mt-0.5 flex-shrink-0" />
                <div>
                    <strong>Referral</strong> – Sumber referensi dan kode afiliasi (jika ada).
                </div>
            </li>
            <li class="flex items-start gap-2">
                <x-heroicon-o-pencil-square class="w-5 h-5 text-secondary mt-0.5 flex-shrink-0" />
                <div>
                    <strong>Catatan</strong> – Catatan internal admin. Dapat diedit dengan mengklik tombol <em>Edit Catatan</em>.
                    Setelah selesai, klik <strong>Simpan Perubahan</strong> atau <strong>Batal</strong> untuk kembali.
                </div>
            </li>
            <li class="flex items-start gap-2">
                <x-heroicon-o-queue-list class="w-5 h-5 text-secondary mt-0.5 flex-shrink-0" />
                <div>
                    <strong>Riwayat Aktivitas</strong> – Log perubahan status secara mendetail.
                    Setiap baris menampilkan tanggal, aksi, dan detail perubahan (old → new).
                </div>
            </li>
        </ul>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Mengedit Catatan</h3>
        <ol class="list-decimal list-inside text-gray-600 space-y-1 mb-4">
            <li>Klik tombol <strong>Edit Catatan</strong> pada kartu Catatan.</li>
            <li>Field catatan akan berubah menjadi mode edit. Isi catatan yang diinginkan.</li>
            <li>Klik <strong>Simpan Perubahan</strong> untuk menyimpan, atau <strong>Batal</strong> untuk kembali ke mode normal.</li>
        </ol>

        <h3 class="text-lg font-semibold text-gray-800 mb-2 font-jakarta">Download Tiket</h3>
        <p class="text-gray-600 mb-4">
            Klik tombol <strong>Download Ticket (PDF)</strong> di bagian action buttons.
            Anda akan menerima file tiket dalam format PDF yang dapat dibagikan kepada pelanggan.
        </p>
    </section>

    <!-- 3.5 Mengubah Status Tiket -->
    <section id="ticket-status" class="pt-20 pb-10">
        <h2 class="text-xl font-semibold text-gray-800 mb-3 font-jakarta">Mengubah Status Tiket</h2>

        <p class="text-gray-600 mb-6">
            Perubahan status tiket dilakukan melalui tombol <strong>Update Status</strong> atau tombol khusus
            <strong>Check‑in / Check‑out</strong> yang muncul sesuai kondisi tiket saat ini.
        </p>

        {{-- Status flow scenarios --}}
        <div class="space-y-8">
            <!-- 1. Booked + Pending -->
            <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 font-jakarta flex items-center gap-2 mb-3">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 uppercase">booked</span>
                    <span>+</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 uppercase">pending</span>
                </h3>
                <p class="text-sm text-gray-600 mb-3">Tiket baru dipesan, menunggu pembayaran.</p>
                <ul class="list-disc list-inside text-sm text-gray-600 space-y-1">
                    <li><strong>Update menjadi PAID</strong> → Status pembayaran berubah menjadi <em>paid</em>. Pilih ini jika Anda sudah memverifikasi pembayaran pelanggan.</li>
                    <li><strong>Update menjadi FAILED</strong> → Status pembayaran menjadi <em>failed</em> dan status tiket menjadi <em>cancelled</em>. Pilih ini untuk menggagalkan pesanan (contoh: pelanggan tidak merespons atau ingin membatalkan).</li>
                </ul>
            </div>

            <!-- 2. Booked + Paid -->
            <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 font-jakarta flex items-center gap-2 mb-3">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 uppercase">booked</span>
                    <span>+</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 uppercase">paid</span>
                </h3>
                <p class="text-sm text-gray-600 mb-3">Pembayaran lunas, tiket siap digunakan.</p>
                <ul class="list-disc list-inside text-sm text-gray-600 space-y-1">
                    <li><strong>Tandai sudah check‑in</strong> → Status tiket menjadi <em>active</em>. Gunakan saat pelanggan tiba di lokasi. (Aksi ini juga bisa dilakukan melalui <em>AW Ticket Scanner</em> dengan scan tiket.)</li>
                    <li><strong>Refund & Cancel Tiket</strong> → Status pembayaran menjadi <em>refunded</em> dan tiket menjadi <em>cancelled</em>. Pilih jika pelanggan meminta pengembalian dana sebelum check‑in.</li>
                </ul>
            </div>

            <!-- 3. Active + Paid -->
            <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 font-jakarta flex items-center gap-2 mb-3">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 uppercase">active</span>
                    <span>+</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 uppercase">paid</span>
                </h3>
                <p class="text-sm text-gray-600 mb-3">Pelanggan sedang berada di lokasi.</p>
                <ul class="list-disc list-inside text-sm text-gray-600 space-y-1">
                    <li><strong>Tandai sudah check‑out</strong> → Status tiket menjadi <em>checked_out</em>. Klik saat pelanggan meninggalkan lokasi.</li>
                </ul>
            </div>

            <!-- 4. Cancelled + Failed/Refunded -->
            <div class="bg-gray-50 rounded-lg p-5 border border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 font-jakarta flex items-center gap-2 mb-3">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 uppercase">cancelled</span>
                    <span>+</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 uppercase">failed</span>
                    <span class="text-gray-400">/</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800 uppercase">refunded</span>
                </h3>
                <p class="text-sm text-gray-600 mb-3">Tiket dibatalkan, pembayaran gagal atau sudah dikembalikan.</p>
                <ul class="list-disc list-inside text-sm text-gray-600 space-y-1">
                    <li><strong>Kembalikan ke PENDING</strong> → Status tiket kembali menjadi <em>booked</em> dan pembayaran menjadi <em>pending</em>. Gunakan hanya jika tiket akan digunakan kembali.</li>
                </ul>
            </div>
        </div>

        <div class="mt-10 p-6 bg-gradient-to-r from-blue-50 to-green-50 rounded-xl border border-blue-200 overflow-x-auto">
            <h3 class="text-lg font-semibold text-gray-800 font-jakarta mb-4">Alur Lengkap Status Tiket</h3>

            <!-- Alur Ideal -->
            <div class="mb-6">
                <p class="text-sm font-semibold text-gray-700 mb-2">Alur Ideal</p>
                <div class="flex flex-nowrap items-center gap-2 text-sm font-nunito text-gray-700 min-w-max">
                    <span class="bg-blue-100 px-2 py-1 rounded text-blue-800 whitespace-nowrap">booked + pending</span>
                    <span class="text-gray-400">→</span>
                    <span class="bg-blue-100 px-2 py-1 rounded text-blue-800 whitespace-nowrap">booked + paid</span>
                    <span class="text-gray-400">→</span>
                    <span class="bg-green-100 px-2 py-1 rounded text-green-800 whitespace-nowrap">active + paid</span>
                    <span class="text-gray-400">→</span>
                    <span class="bg-orange-100 px-2 py-1 rounded text-orange-800 whitespace-nowrap">checked_out + paid</span>
                </div>
            </div>

            <!-- Alur Pembatalan -->
            <div class="mb-4">
                <p class="text-sm font-semibold text-gray-700 mb-2">Alur Pembatalan</p>
                <div class="flex flex-nowrap items-center gap-2 text-sm font-nunito text-gray-700 min-w-max">
                    <span class="bg-blue-100 px-2 py-1 rounded text-blue-800 whitespace-nowrap">booked + pending</span>
                    <span class="text-gray-400">→</span>
                    <span class="bg-red-100 px-2 py-1 rounded text-red-800 whitespace-nowrap">cancelled + failed</span>
                    <span class="text-gray-400">→</span>
                    <span class="text-gray-500 italic whitespace-nowrap">dapat dikembalikan ke</span>
                    <span class="text-gray-400">→</span>
                    <span class="bg-blue-100 px-2 py-1 rounded text-blue-800 whitespace-nowrap">booked + pending</span>
                </div>
            </div>

            <!-- Alur Refund -->
            <div>
                <p class="text-sm font-semibold text-gray-700 mb-2">Alur Refund</p>
                <div class="flex flex-nowrap items-center gap-2 text-sm font-nunito text-gray-700 min-w-max">
                    <span class="bg-blue-100 px-2 py-1 rounded text-blue-800 whitespace-nowrap">booked + pending</span>
                    <span class="text-gray-400">→</span>
                    <span class="bg-blue-100 px-2 py-1 rounded text-blue-800 whitespace-nowrap">booked + paid</span>
                    <span class="text-gray-400">→</span>
                    <span class="bg-red-100 px-2 py-1 rounded text-red-800 whitespace-nowrap">cancelled + refunded</span>
                    <span class="text-gray-400">→</span>
                    <span class="text-gray-500 italic whitespace-nowrap">dapat dikembalikan ke</span>
                    <span class="text-gray-400">→</span>
                    <span class="bg-blue-100 px-2 py-1 rounded text-blue-800 whitespace-nowrap">booked + pending</span>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection