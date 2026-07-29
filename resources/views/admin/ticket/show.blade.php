@extends('layouts.admin')

@section('title', $ticket->code)
@section('page_title', $ticket->code)

@section('content')
<div class="space-y-6" id="ticket-admin-container"
    data-payment-status="{{ $ticket->payment_status }}"
    data-ticket-status="{{ $ticket->ticket_status }}">

    <!-- breadcrumb -->
    <div class="">
        <nav class="flex items-center space-x-2 text-sm text-gray-500 flex-wrap">
            <a href="{{ url('/admin') }}" class="hover:text-secondary transition">Dashboard</a>
            <x-heroicon-o-chevron-right class="w-4 h-4 text-gray-400" />
            <a href="{{ url('/admin/ticket') }}" class="hover:text-secondary transition">Tiket</a>
            <x-heroicon-o-chevron-right class="w-4 h-4 text-gray-400" />
            <span class="font-medium text-secondary">{{$ticket->code}}</span>
        </nav>
    </div>

    <!-- ACTION STATUS -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <!-- left -->
        <div class="flex flex-wrap gap-3">
            @if ($ticket->ticket_status === 'booked' ||
            ($ticket->ticket_status === 'cancelled' && in_array($ticket->payment_status, ['failed', 'refunded'])))
            <button id="actionStatusBtn"
                class="inline-flex items-center bg-secondary hover:bg-secondary/80 text-white font-medium px-5 py-2 rounded-md transition">
                <x-heroicon-o-arrow-path class="w-5 h-5 mr-2" />
                Update Status
            </button>

            @if ($ticket->payment_status === 'paid' && $ticket->ticket_status === 'booked')
            <button id="checkInBtn"
                class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-medium px-5 py-2 rounded-md transition">
                <x-heroicon-o-check-circle class="w-5 h-5 mr-2" />
                Tandai sudah check‑in
            </button>
            @endif
            @endif

            @if ($ticket->ticket_status === 'active' && $ticket->payment_status === 'paid')
            <button id="checkOutBtn"
                class="inline-flex items-center bg-orange-500 hover:bg-orange-600 text-white font-medium px-5 py-2 rounded-md transition">
                <x-heroicon-o-arrow-right-circle class="w-5 h-5 mr-2" />
                Tandai sudah check‑out
            </button>
            @endif

            @if ($ticket->ticket_status === 'checked_out')
            <div class="bg-blue-50 border border-blue-200 rounded-md px-5 py-2 text-sm text-blue-800">
                Tiket sudah check‑out. Tidak ada aksi lanjutan.
            </div>
            @elseif ($ticket->ticket_status === 'expired')
            <div class="bg-yellow-50 border border-yellow-200 rounded-md px-5 py-2 text-sm text-yellow-800">
                Tiket sudah kedaluwarsa. Tidak ada aksi lanjutan.
            </div>
            @endif
        </div>

        <!-- right -->
        <button id="download-pdf-btn"
            class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-md transition">
            <x-heroicon-o-arrow-down-tray class="w-5 h-5 mr-2" />
            Download Ticket (PDF)
        </button>
    </div>

    <!-- TICKET INFORMATION -->
    <div class="bg-surface rounded-xl shadow border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 font-jakarta">Informasi Tiket</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <dt class="text-xs text-gray-600 uppercase tracking-wide font-nunito">Kode Tiket</dt>
                <dd class="mt-1 font-bold text-secondary text-2xl">{{ $ticket->code }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-600 uppercase tracking-wide font-nunito">Tanggal Dibuat</dt>
                <dd class="mt-1 text-sm">{{ $ticket->created_at->setTimezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-600 uppercase tracking-wide font-nunito">Terakhir Update</dt>
                <dd class="mt-1 text-sm">{{ $ticket->updated_at->setTimezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }}</dd>
            </div>
        </div>
    </div>

    <!-- GRID CARDS -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- status -->
        <div class="bg-surface rounded-xl shadow border border-gray-200 p-5">
            <h3 class="text-lg font-bold text-gray-800 mb-4 font-jakarta">Status Tiket</h3>
            <dl class="grid grid-cols-2 gap-5 text-sm">
                <dt class="text-gray-600 font-nunito">Payment Status</dt>
                <dd>
                    @php
                    $paymentColors = [
                    'pending' => 'bg-blue-100 text-blue-800 border-blue-300',
                    'paid' => 'bg-green-100 text-green-800 border-green-300',
                    'failed' => 'bg-red-100 text-red-800 border-red-300',
                    'refunded'=> 'bg-gray-100 text-gray-800 border-gray-300',
                    ];
                    $paymentExplanations = [
                    'pending' => 'Menunggu pembayaran pelanggan.',
                    'paid' => 'Pembayaran pelanggan berhasil dan lunas.',
                    'failed' => 'Pembayaran pelanggan gagal.',
                    'refunded'=> 'Uang dikembalikan setelah pelanggan bayar.',
                    ];
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $paymentColors[$ticket->payment_status] }} uppercase w-fit">
                        <x-heroicon-s-banknotes class="w-4 h-4 mr-1.5" />
                        {{ ucfirst($ticket->payment_status) }}
                    </span>
                    <p class="text-xs text-gray-600 mt-1 leading-relaxed">{{ $paymentExplanations[$ticket->payment_status] }}</p>
                </dd>

                <dt class="text-gray-600 font-nunito">Ticket Status</dt>
                <dd>
                    @php
                    $ticketColors = [
                    'booked' => 'bg-blue-100 text-blue-800 border-blue-300',
                    'active' => 'bg-green-100 text-green-800 border-green-300',
                    'checked_out' => 'bg-orange-100 text-orange-800 border-orange-300',
                    'expired' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                    'cancelled' => 'bg-red-100 text-red-800 border-red-300',
                    ];
                    $ticketExplanations = [
                    'booked' => 'Tiket dipesan.',
                    'active' => 'Tiket digunakan di lokasi wisata.',
                    'checked_out' => 'Tiket sudah selesai digunakan / pelanggan meninggalkan lokasi wisata.',
                    'expired' => 'Tiket kadaluarsa dan tidak dapat digunakan.',
                    'cancelled' => 'Tiket dibatalkan dan tidak dapat digunakan.',
                    ];
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $ticketColors[$ticket->ticket_status] }} uppercase w-fit">
                        <x-heroicon-s-ticket class="w-4 h-4 mr-1.5" />
                        {{ match($ticket->ticket_status) {
                    'booked'      => 'Booked',
                    'active'      => 'Active',
                    'checked_out' => 'Checked Out',
                    'expired'     => 'Expired',
                    'cancelled'   => 'Cancelled',
                    default       => ucfirst(str_replace('_', ' ', $ticket->ticket_status))
                } }}
                    </span>
                    <p class="text-xs text-gray-600 mt-1 leading-relaxed">{{ $ticketExplanations[$ticket->ticket_status] }}</p>
                </dd>
            </dl>
        </div>

        <!-- timeline -->
        <div class="bg-surface rounded-xl shadow border border-gray-200 p-5">
            <h3 class="text-lg font-bold text-gray-800 mb-4 font-jakarta">Timeline</h3>
            <div class="relative pl-8 before:absolute before:left-3 before:top-0 before:h-full before:w-px before:bg-gray-200">
                <div class="relative pb-6">
                    <div class="absolute left-[-1.50rem] top-0 w-3 h-3 rounded-full border-2 {{ $ticket->payment_verified_at ? 'bg-green-500 border-green-300' : 'bg-gray-300 border-gray-200' }}"></div>
                    <div class="text-sm">
                        <p class="font-semibold text-gray-800">Verifikasi Pembayaran</p>
                        @if ($ticket->payment_verified_at)
                        <p class="text-gray-600">{{ $ticket->payment_verified_at->setTimezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }}</p>
                        @else
                        <p class="text-gray-400 italic">Belum diverifikasi</p>
                        @endif
                    </div>
                </div>

                <div class="relative pb-6">
                    <div class="absolute left-[-1.50rem] top-0 w-3 h-3 rounded-full border-2 {{ $ticket->checked_in_at ? 'bg-green-500 border-green-300' : 'bg-gray-300 border-gray-200' }}"></div>
                    <div class="text-sm">
                        <p class="font-semibold text-gray-800">Check‑in</p>
                        @if ($ticket->checked_in_at)
                        <p class="text-gray-600">{{ $ticket->checked_in_at->setTimezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }}</p>
                        @else
                        <p class="text-gray-400 italic">Belum check‑in</p>
                        @endif
                    </div>
                </div>

                <div class="relative pb-2">
                    <div class="absolute left-[-1.50rem] top-0 w-3 h-3 rounded-full border-2 {{ $ticket->checked_out_at ? 'bg-green-500 border-green-300' : 'bg-gray-300 border-gray-200' }}"></div>
                    <div class="text-sm">
                        <p class="font-semibold text-gray-800">Check‑out</p>
                        @if ($ticket->checked_out_at)
                        <p class="text-gray-600">{{ $ticket->checked_out_at->setTimezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }}</p>
                        @else
                        <p class="text-gray-400 italic">Belum check‑out</p>
                        @endif
                    </div>
                </div>

                {{-- Duration --}}
                @if ($ticket->checked_in_at && $ticket->checked_out_at)
                @php
                $duration = $ticket->checked_in_at->diff($ticket->checked_out_at);
                $hours = $duration->h + ($duration->days * 24);
                $formattedDuration = sprintf('%02d:%02d:%02d', $hours, $duration->i, $duration->s);
                @endphp
                <div class="mt-2 text-sm bg-gray-50 rounded-lg py-2 inline-block">
                    <span class="font-semibold text-gray-700 font-jakarta">Durasi kunjungan:</span>
                    <span class="text-secondary font-bold ml-1">{{ $formattedDuration }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- customer -->
        <div class="bg-surface rounded-xl shadow border p-5 border-l-4 border-blue-400">
            <h3 class="text-lg font-bold text-gray-800 mb-4 font-jakarta flex items-center gap-2">
                <x-heroicon-o-user class="w-5 h-5 text-blue-500" />
                Pelanggan
            </h3>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <dt class="text-gray-600 font-nunito">Nama</dt>
                <dd class="font-medium text-gray-800">{{ $ticket->customer_name }}</dd>
                <dt class="text-gray-600 font-nunito">No. Telp</dt>
                <dd>{{ $ticket->customer_phone }}</dd>
                @if ($ticket->customer_email)
                <dt class="text-gray-600 font-nunito">Email</dt>
                <dd>{{ $ticket->customer_email }}</dd>
                @endif
            </dl>
        </div>

        <!-- destination -->
        <div x-data="{ showFullDetail: false, fullDetail: '' }"
            x-init="fullDetail = $refs.detailSource.textContent.trim()"
            class="bg-surface rounded-xl shadow border p-5 border-l-4 border-green-400">
            <h3 class="text-lg font-bold text-gray-800 mb-4 font-jakarta flex items-center gap-2">
                <x-heroicon-o-map-pin class="w-5 h-5 text-green-500" />
                Destinasi
            </h3>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <dt class="text-gray-600 font-nunito">Nama</dt>
                <dd class="font-medium text-gray-800">
                    {{ $ticket->destination->name ?? '—' }}
                    @if($ticket->cottage)
                    ({{ $ticket->cottage->name }})
                    @endif
                </dd>

                @if($ticket->ticket_price > 0)
                <dt class="text-gray-600 font-nunito">Harga Tiket</dt>
                <dd>Rp {{ number_format($ticket->ticket_price, 0, ',', '.') }}</dd>
                @endif

                @if ($ticket->destination->address)
                <dt class="text-gray-600 font-nunito">Alamat</dt>
                <dd>{{ $ticket->destination->address }}</dd>
                @endif

                @if ($ticket->customer_destination_detail)
                <dt class="text-gray-600 font-nunito">Detail Pesanan</dt>
                <dd class="col-span-2 mt-1 bg-gray-100 p-1 rounded">
                    {{-- Hidden element holding the full text --}}
                    <span x-ref="detailSource" class="hidden">{{ $ticket->customer_destination_detail }}</span>
                    <p class="text-gray-800 whitespace-pre-line cursor-pointer"
                        x-text="showFullDetail ? fullDetail : (fullDetail.length > 500 ? fullDetail.substring(0, 500) + ' ...' : fullDetail)"
                        @click="showFullDetail = !showFullDetail"></p>
                    <p x-show="fullDetail.length > 500 && !showFullDetail"
                        class="text-secondary font-semibold text-xs cursor-pointer hover:underline mt-1"
                        @click="showFullDetail = true">
                        (lihat lebih lengkap)
                    </p>
                </dd>
                @endif
            </dl>
        </div>

        <!-- visit date -->
        <div class="bg-surface rounded-xl shadow border p-5 border-l-4 border-purple-400">
            <h3 class="text-lg font-bold text-gray-800 mb-4 font-jakarta flex items-center gap-2">
                <x-heroicon-o-calendar-days class="w-5 h-5 text-purple-500" />
                Tanggal Kunjungan
            </h3>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <dt class="text-gray-600 font-nunito">Kedatangan</dt>
                <dd>{{ $ticket->visit_date ? $ticket->visit_date->format('d M Y') : '—' }}</dd>
                <dt class="text-gray-600 font-nunito">Kepulangan</dt>
                <dd>{{ $ticket->departure_date ? $ticket->departure_date->format('d M Y') : '—' }}</dd>
                @if ($ticket->visit_date && $ticket->departure_date)
                @php
                $totalDays = $ticket->visit_date->diffInDays($ticket->departure_date) + 1;
                @endphp
                <dt class="text-gray-600 font-nunito">Total Hari</dt>
                <dd>{{ $totalDays }} hari</dd>
                @endif
            </dl>
        </div>

        <!-- referral -->
        <div class="bg-surface rounded-xl shadow border p-5 border-l-4 border-orange-400">
            <h3 class="text-lg font-bold text-gray-800 mb-4 font-jakarta flex items-center gap-2">
                <x-heroicon-o-share class="w-5 h-5 text-orange-500" />
                Referral
            </h3>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <dt class="text-gray-600 font-nunito">Affiliate Code</dt>
                <dd>
                    @if ($ticket->affiliate)
                    <span class="font-semibold text-secondary">{{ $ticket->affiliate->code }}</span>
                    @else
                    <span class="text-gray-400">—</span>
                    @endif
                </dd>
                <dt class="text-gray-600 font-nunito">Source</dt>
                <dd>
                    @if ($ticket->referral_source)
                    {{ implode(', ', explode(',', $ticket->referral_source)) }}
                    @else
                    —
                    @endif
                </dd>
            </dl>
        </div>
    </div>

    <!-- NOTES  -->
    <div x-data="{ editNotes: false, submittingNotes: false }" class="bg-surface rounded-xl shadow border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-800 font-jakarta">Catatan</h3>
        <p class="text-sm text-gray-600 font-nunito mb-4">Isi catatan tertentu terkait tiket ini.</p>
        <form action="{{ route('admin.ticket.updateNotes', $ticket->id) }}" method="POST" x-on:submit="submittingNotes = true">
            @csrf
            <div x-show="!editNotes">
                <div class="text-sm text-gray-800 whitespace-pre-line">{{ $ticket->notes ?? 'Tidak ada catatan.' }}</div>
                <button type="button" @click="editNotes = true" class="mt-5 inline-flex items-center bg-secondary hover:bg-secondary/80 text-white font-medium px-4 py-2 rounded-md transition">
                    <x-heroicon-o-pencil-square class="w-5 h-5 mr-2" />
                    Edit Catatan
                </button>
            </div>
            <div x-show="editNotes" x-cloak class="space-y-3">
                <textarea name="notes" rows="4" class="w-full border border-gray-200 rounded-lg shadow px-5 py-2 focus:outline-none">{{ old('notes', $ticket->notes) }}</textarea>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="editNotes = false" :disabled="submittingNotes" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium px-5 py-2 rounded-md transition disabled:opacity-50 disabled:cursor-not-allowed">
                        Batal
                    </button>
                    <button type="submit" :disabled="submittingNotes" class="bg-secondary hover:bg-secondary/80 text-white font-medium px-5 py-2 rounded-md transition disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center">
                        <span x-show="!submittingNotes" class="inline-flex items-center">
                            <x-heroicon-o-check-circle class="w-5 h-5 mr-2" />
                            Simpan Perubahan
                        </span>
                        <span x-show="submittingNotes" class="inline-flex items-center">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- TICKET LOGS -->
    @if($logs->count() > 0)
    <div class="bg-surface rounded-xl shadow border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 font-jakarta">Riwayat Aktivitas</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 max-w-[300px]">Tanggal</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 max-w-[300px]">Aksi</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600 max-w-[300px]">Detail Perubahan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($logs as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap text-gray-500 max-w-[300px]">{{ $log->created_at->setTimezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3 text-gray-800 max-w-[300px]">{{ $log->action }}</td>
                        <td class="px-4 py-3 text-gray-800 max-w-[300px]">
                            @if($log->changes)
                            @if(isset($log->changes['old']) && isset($log->changes['new']))
                            @php
                            $lines = [];
                            foreach ($log->changes['old'] as $key => $oldValue) {
                            $newValue = $log->changes['new'][$key] ?? null;
                            if ($oldValue !== $newValue) {
                            $label = match($key) {
                            'ticket_status' => 'Ticket Status',
                            'payment_status' => 'Payment Status',
                            default => ucfirst(str_replace('_', ' ', $key))
                            };
                            $oldText = is_string($oldValue) ? ucfirst($oldValue) : $oldValue;
                            $newText = is_string($newValue) ? ucfirst($newValue) : $newValue;
                            $lines[] = "{$label}: {$oldText} → {$newText}";
                            }
                            }
                            @endphp
                            @foreach($lines as $line)
                            <div class="text-sm leading-relaxed">{{ $line }}</div>
                            @endforeach
                            @else
                            <div class="text-sm leading-relaxed whitespace-pre-wrap">@json($log->changes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)</div>
                            @endif
                            @else
                            —
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($logs->hasPages())
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
    @endif
</div>

<!-- hidden forms for status updates -->
<form id="statusForm" action="{{ route('admin.ticket.updateStatus', $ticket->id) }}" method="POST" class="hidden">
    @csrf
    <input type="hidden" name="action" id="statusActionInput">
</form>

<form id="checkInForm" action="{{ route('admin.ticket.checkIn', $ticket->id) }}" method="POST" class="hidden">
    @csrf
</form>

<form id="checkOutForm" action="{{ route('admin.ticket.checkOut', $ticket->id) }}" method="POST" class="hidden">
    @csrf
</form>

<!-- hidden pdf qr -->
<div class="hidden">
    <div id="ticket-data-container"
        data-code="{{ $ticket->code }}"
        data-destination="{{ $ticket->destination->name }}"
        data-cottage="{{ $ticket->cottage->name ?? '' }}"
        data-price="Rp {{ number_format($ticket->ticket_price, 0, ',', '.') }}"
        data-price-raw="{{ $ticket->ticket_price }}"
        data-customer="{{ $ticket->customer_name }}"
        data-phone="{{ $ticket->customer_phone }}"
        data-visit-date="{{ $ticket->visit_date ? $ticket->visit_date->format('d M Y') : '' }}"
        data-departure-date="{{ $ticket->departure_date ? $ticket->departure_date->format('d M Y') : '' }}"
        data-destination-detail="{{ $ticket->customer_destination_detail ?? '' }}">
    </div>
</div>

@include('partials.sweetalert')
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('ticket-admin-container');
        if (!container) return;

        const currentPayment = container.dataset.paymentStatus;
        const currentTicket = container.dataset.ticketStatus;

        //update status (only for 'booked' tickets)
        const actionBtn = document.getElementById('actionStatusBtn');
        if (actionBtn) {
            actionBtn.addEventListener('click', function() {
                let html = '';
                if (currentPayment === 'pending') {
                    html += `
                    <div class="flex flex-col gap-2 text-left">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="statusAction" value="mark_paid" class="form-radio text-green-500">
                            <span class="font-medium">Update menjadi PAID (sudah bayar)</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="statusAction" value="mark_failed" class="form-radio text-red-500">
                            <span class="font-medium">Update menjadi FAILED (gagal bayar)</span>
                        </label>
                    </div>`;
                }
                if (currentPayment === 'paid') {
                    html += `
                    <div class="flex flex-col gap-2 text-left">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="statusAction" value="mark_refunded" class="form-radio text-gray-500">
                            <span class="font-medium">Refund & Cancel Tiket</span>
                        </label>
                    </div>`;
                }
                if (currentPayment === 'failed' || currentPayment === 'refunded') {
                    html += `
                    <div class="flex flex-col gap-2 text-left">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="statusAction" value="return_to_pending" class="form-radio text-blue-500">
                            <span class="font-medium">Kembalikan ke PENDING (tiket kembali booked)</span>
                        </label>
                    </div>`;
                }

                if (html === '') {
                    Swal.fire('No actions available.');
                    return;
                }

                Swal.fire({
                    title: 'Update Status',
                    html: html,
                    showCancelButton: true,
                    confirmButtonText: 'Submit',
                    cancelButtonText: 'Cancel',
                    preConfirm: () => {
                        const selected = document.querySelector('input[name="statusAction"]:checked');
                        if (!selected) {
                            Swal.showValidationMessage('Please select an action');
                            return false;
                        }
                        return selected.value;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('statusActionInput').value = result.value;
                        document.getElementById('statusForm').submit();
                    }
                });
            });
        }

        //check in button
        const checkInBtn = document.getElementById('checkInBtn');
        if (checkInBtn) {
            checkInBtn.addEventListener('click', function() {
                Swal.fire({
                    text: 'Tandai tiket sebagai check‑in (aktif)?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, check‑in',
                    cancelButtonText: 'Cancel',
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('checkInForm').submit();
                    }
                });
            });
        }

        //check out button
        const checkOutBtn = document.getElementById('checkOutBtn');
        if (checkOutBtn) {
            checkOutBtn.addEventListener('click', function() {
                Swal.fire({
                    text: 'Tandai tiket sudah check‑out?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, check‑out',
                    cancelButtonText: 'Cancel',
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('checkOutForm').submit();
                    }
                });
            });
        }

        //ticket pdf download
        document.getElementById('download-pdf-btn').addEventListener('click', function() {
            const dataContainer = document.getElementById('ticket-data-container');
            if (!dataContainer) {
                Swal.fire('Error', 'Data tiket tidak ditemukan.', 'error');
                return;
            }

            const ticketData = {
                code: dataContainer.dataset.code,
                destination: dataContainer.dataset.destination,
                price: dataContainer.dataset.price,
                priceRaw: parseFloat(dataContainer.dataset.priceRaw) || 0,
                customer: dataContainer.dataset.customer,
                phone: dataContainer.dataset.phone,
                visitDate: dataContainer.dataset.visitDate || '',
                departureDate: dataContainer.dataset.departureDate || '',
                cottage: dataContainer.dataset.cottage || '',
                destinationDetail: dataContainer.dataset.destinationDetail || ''
            };

            window.downloadTicketPDF(ticketData).catch(err => {
                console.error('PDF generation failed:', err);
                Swal.fire({
                    icon: 'error',
                    text: 'Tidak dapat membuat PDF. Silakan coba lagi.'
                });
            });
        });
    });
</script>
@endpush