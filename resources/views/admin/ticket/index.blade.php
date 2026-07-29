@extends('layouts.admin')

@section('title', 'Tiket')
@section('page_title', 'Tiket')

@section('content')
<div class="space-y-6">

    <!-- breadcrumb -->
    <div class="">
        <nav class="flex items-center space-x-2 text-sm text-gray-500">
            <a href="{{ url('/admin') }}" class="hover:text-secondary transition">Dashboard</a>
            <x-heroicon-o-chevron-right class="w-4 h-4 text-gray-400" />
            <span class="font-medium text-secondary">Tiket</span>
        </nav>
    </div>

    <!-- CARDS -->
    <div class="hidden md:grid md:grid-cols-3 gap-4">
        <!-- total -->
        <div class="bg-surface rounded-xl shadow border border-gray-200 p-5">
            <div class="flex items-center gap-2">
                <div class="rounded bg-gray-200 p-1 text-center">
                    <x-heroicon-o-ticket class="w-4 h-4" />
                </div>
                <p class="text-sm text-gray-500 uppercase font-medium">Total Tiket</p>
            </div>
            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $total }}</p>
        </div>
        <!-- active -->
        <div class="bg-surface rounded-xl shadow border border-gray-200 p-5">
            <div class="flex items-center gap-2">
                <div class="rounded bg-green-200 p-1 text-center">
                    <x-heroicon-o-ticket class="w-4 h-4 text-green-700" />
                </div>
                <p class="text-sm text-green-600 uppercase font-medium">Aktif</p>
            </div>
            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $active }}</p>
        </div>
        <!-- inactive -->
        <div class="bg-surface rounded-xl shadow border border-gray-200 p-5">
            <div class="flex items-center gap-2">
                <div class="rounded bg-red-200 p-1 text-center">
                    <x-heroicon-o-ticket class="w-4 h-4 text-red-700" />
                </div>
                <p class="text-sm text-red-600 uppercase font-medium">Inaktif</p>
            </div>
            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $inactive }}</p>
        </div>
    </div>

    <!-- TOOLBAR -->
    <div class="flex flex-col md:flex-row md:items-center gap-3 justify-between">
        <form method="GET" action="{{ route('admin.ticket.index') }}" class="flex flex-col md:flex-row gap-3">
            <!-- search -->
            <div class="flex items-center gap-3 border border-gray-200 bg-surface rounded-md shadow px-5 py-2 focus:outline-none">
                <x-heroicon-s-magnifying-glass class="w-5 h-5 text-gray-400" />
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Cari kode / nama / no.telp"
                    x-data="{}"
                    @input.debounce.500ms="$el.form.submit()"
                    autocomplete="off"
                    class="outline-none bg-transparent w-full">
            </div>

            <div class="flex gap-3">
                <!-- sort -->
                <div class="flex-1 md:flex-none">
                    <select name="sort" onchange="this.form.submit()"
                        class="border border-gray-200 bg-surface rounded-md shadow px-5 py-2 focus:outline-none w-full">
                        <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ $sort == 'oldest' ? 'selected' : '' }}>Terlama</option>
                    </select>
                </div>

                <!-- limit -->
                <div class="flex-1 md:flex-none">
                    <select name="per_page" onchange="this.form.submit()"
                        class="border border-gray-200 bg-surface rounded-md shadow px-5 py-2 focus:outline-none w-full">
                        <option value="30" {{ $perPage == 30 ? 'selected' : '' }}>30</option>
                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                        <option value="80" {{ $perPage == 80 ? 'selected' : '' }}>80</option>
                    </select>
                </div>
            </div>


            <input type="hidden" name="page" value="{{ request('page', 1) }}">
        </form>

        <!-- export csv -->
        <div class="flex items-center" id="export-btn-container">
            <button type="button" onclick="showExportDialog()"
                class="w-full inline-flex items-center justify-center bg-secondary hover:bg-secondary/80 text-white font-medium px-5 py-2 rounded-md transition text-sm">
                <x-heroicon-o-arrow-down-tray class="w-5 h-5 mr-2" />
                Ekspor CSV
            </button>
        </div>
    </div>

    <!-- TABLE -->
    <div class="bg-surface rounded-xl shadow border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 table-fixed">
                <thead class="bg-secondary/10">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-secondary uppercase tracking-wider whitespace-nowrap max-w-[300px]">Kode</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-secondary uppercase tracking-wider whitespace-nowrap max-w-[400px]">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-secondary uppercase tracking-wider whitespace-nowrap max-w-[400px]">Destinasi</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-secondary uppercase tracking-wider whitespace-nowrap max-w-[300px]">Tgl Kunjungan</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-secondary uppercase tracking-wider whitespace-nowrap max-w-[300px]">Referral</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-secondary uppercase tracking-wider whitespace-nowrap max-w-[300px]">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-secondary uppercase tracking-wider whitespace-nowrap max-w-[200px]">Catatan</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-secondary uppercase tracking-wider whitespace-nowrap max-w-[300px]">Dibuat</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($tickets as $ticket)
                    <tr class="hover:bg-gray-50 transition cursor-pointer"
                        data-url="{{ route('admin.ticket.show', $ticket->id) }}">
                        <!-- code -->
                        <td class="px-6 py-4 border-r border-gray-200 max-w-[300px]">
                            <span class="font-bold text-secondary whitespace-nowrap">{{ $ticket->code }}</span>
                        </td>
                        <!-- customer -->
                        <td class="px-6 py-4 border-r border-gray-200 max-w-[400px]" title="{{ $ticket->customer_name }} - {{ $ticket->customer_phone }}">
                            <div class="font-medium text-gray-900 truncate whitespace-nowrap">{{ $ticket->customer_name }}</div>
                            <div class="text-xs text-gray-600 truncate whitespace-nowrap">{{ $ticket->customer_phone }}</div>
                            @if ($ticket->customer_email)
                            <div class="text-xs text-gray-600 truncate whitespace-nowrap">{{ $ticket->customer_email }}</div>
                            @endif
                        </td>
                        <!-- destination -->
                        <td class="px-6 py-4 border-r border-gray-200 max-w-[400px]" title="{{ $ticket->destination->name ?? '' }}">
                            <div class="font-medium text-gray-900 truncate whitespace-nowrap">{{ $ticket->destination->name ?? '—' }}</div>
                            <div class="text-xs text-gray-600 whitespace-nowrap">
                                @if($ticket->ticket_price > 0)
                                Rp {{ number_format($ticket->ticket_price, 0, ',', '.') }}
                                @else
                                —
                                @endif
                            </div>
                        </td>
                        <!-- visit and departure -->
                        <td class="px-6 py-4 border-r border-gray-200 max-w-[300px]">
                            @if ($ticket->visit_date)
                            <div class="text-sm text-gray-800 whitespace-nowrap">{{ $ticket->visit_date->format('d M Y') }}</div>
                            @endif
                            @if ($ticket->departure_date)
                            <div class="text-xs text-gray-600 whitespace-nowrap">s/d {{ $ticket->departure_date->format('d M Y') }}</div>
                            @else
                            <span class="text-xs text-gray-400 whitespace-nowrap">—</span>
                            @endif
                        </td>
                        <!-- referral -->
                        <td class="px-6 py-4 border-r border-gray-200 max-w-[300px]">
                            @if ($ticket->affiliate)
                            <span class="inline-flex items-center rounded text-sm font-medium text-secondary truncate whitespace-nowrap">
                                <x-heroicon-o-share class="w-3 h-3 text-orange-500 mr-1" />
                                {{ $ticket->affiliate->code }}
                            </span>
                            @endif
                            @if ($ticket->referral_source)
                            <div class="text-xs text-gray-600 mt-1 truncate whitespace-nowrap"> {{ implode(', ', explode(',', $ticket->referral_source)) }}</div>
                            @else
                            <span class="text-xs text-gray-400 whitespace-nowrap">—</span>
                            @endif
                        </td>
                        <!-- payment & ticket status -->
                        <td class="px-6 py-4 border-r border-gray-200 max-w-[300px]">
                            <div class="flex flex-col gap-1 uppercase">
                                {{-- Payment Status --}}
                                @if ($ticket->payment_status == 'pending')
                                <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 whitespace-nowrap">
                                    <x-heroicon-s-banknotes class="w-4 h-4 mr-1" />
                                    pending
                                </span>
                                @elseif ($ticket->payment_status == 'paid')
                                <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 whitespace-nowrap">
                                    <x-heroicon-s-banknotes class="w-4 h-4 mr-1" />
                                    paid
                                </span>
                                @elseif ($ticket->payment_status == 'failed')
                                <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 whitespace-nowrap">
                                    <x-heroicon-s-banknotes class="w-4 h-4 mr-1" />
                                    failed
                                </span>
                                @elseif ($ticket->payment_status == 'refunded')
                                <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 whitespace-nowrap">
                                    <x-heroicon-s-banknotes class="w-4 h-4 mr-1" />
                                    refunded
                                </span>
                                @endif

                                {{-- Ticket Status --}}
                                @if ($ticket->ticket_status == 'booked')
                                <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 whitespace-nowrap">
                                    <x-heroicon-s-ticket class="w-4 h-4 mr-1" />
                                    booked
                                </span>
                                @elseif ($ticket->ticket_status == 'active')
                                <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 whitespace-nowrap">
                                    <x-heroicon-s-ticket class="w-4 h-4 mr-1" />
                                    active
                                </span>
                                @elseif ($ticket->ticket_status == 'checked_out')
                                <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-800 whitespace-nowrap">
                                    <x-heroicon-s-ticket class="w-4 h-4 mr-1" />
                                    checked‑out
                                </span>
                                @elseif ($ticket->ticket_status == 'expired')
                                <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 whitespace-nowrap">
                                    <x-heroicon-s-ticket class="w-4 h-4 mr-1" />
                                    expired
                                </span>
                                @elseif ($ticket->ticket_status == 'cancelled')
                                <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 whitespace-nowrap">
                                    <x-heroicon-s-ticket class="w-4 h-4 mr-1" />
                                    cancelled
                                </span>
                                @endif
                            </div>
                        </td>
                        <!-- catatan -->
                        <td class="px-6 py-4 border-r border-gray-200 text-gray-600 text-sm max-w-[200px]">
                            <div class="truncate">{{ $ticket->notes ?: '—' }}</div>
                        </td>
                        <!-- created at -->
                        <td class="px-6 py-4 text-sm text-gray-800 whitespace-nowrap max-w-[300px]">
                            {{ $ticket->created_at->setTimezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-10 text-center text-gray-500">
                            Tidak ada data tiket.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- pagination -->
        @if ($tickets->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $tickets->links() }}
        </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script>
    //export csv dialog
    function showExportDialog() {
        const today = new Date().toISOString().split('T')[0];

        Swal.fire({
            title: 'Ekspor Tiket ke CSV',
            html: `
        <div class="text-left space-y-4">
            <div>
                <label class="block text-sm text-gray-900 mb-1 font-nunito font-semibold">Ekspor berdasarkan kode</label>
                <input type="text" id="export-code" class="swal2-input" placeholder="Kode tiket">
            </div>
            <div class="border-t pt-4">
                <p class="block text-sm text-gray-900 mb-3 font-semibold">Ekspor banyak tiket</p>
                <label class="block text-sm text-gray-700 mb-1">Tanggal Mulai</label>
                <input type="date" id="export-start" class="swal2-input" max="${today}">
            </div>
            <div>
                <label class="block text-sm text-gray-700 mb-1">Tanggal Akhir</label>
                <input type="date" id="export-end" class="swal2-input" max="${today}">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" id="export-all" class="form-checkbox text-secondary">
                <label for="export-all" class="text-sm text-gray-700">Unduh semua data (abaikan tanggal & kode)</label>
            </div>
        </div>
        `,
            showCancelButton: true,
            confirmButtonText: 'Unduh CSV',
            cancelButtonText: 'Batal',
            didOpen: () => {
                const codeInput = document.getElementById('export-code');
                const startInput = document.getElementById('export-start');
                const endInput = document.getElementById('export-end');
                const allCheckbox = document.getElementById('export-all');

                function toggleFields() {
                    const hasCode = codeInput.value.trim() !== '';
                    startInput.disabled = hasCode || allCheckbox.checked;
                    endInput.disabled = hasCode || allCheckbox.checked;
                    allCheckbox.disabled = hasCode;
                    if (hasCode) {
                        startInput.value = '';
                        endInput.value = '';
                        allCheckbox.checked = false;
                    }
                }

                codeInput.addEventListener('input', toggleFields);
                allCheckbox.addEventListener('change', function() {
                    if (this.checked) {
                        startInput.disabled = true;
                        endInput.disabled = true;
                        startInput.value = '';
                        endInput.value = '';
                    } else {
                        const hasCode = codeInput.value.trim() !== '';
                        startInput.disabled = hasCode;
                        endInput.disabled = hasCode;
                    }
                });
                toggleFields();
            },
            preConfirm: () => {
                const code = document.getElementById('export-code').value.trim();
                const all = document.getElementById('export-all').checked;

                if (code) {
                    return {
                        code,
                        all: false
                    };
                }

                if (!all) {
                    const start = document.getElementById('export-start').value;
                    const end = document.getElementById('export-end').value;
                    if (!start || !end) {
                        Swal.showValidationMessage('Isi tanggal mulai dan akhir, atau centang "Semua".');
                        return false;
                    }
                    if (new Date(start) > new Date(end)) {
                        Swal.showValidationMessage('Tanggal mulai tidak boleh lebih besar dari tanggal akhir.');
                        return false;
                    }
                    return {
                        start_date: start,
                        end_date: end,
                        all: false
                    };
                }
                return {
                    all: true
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const params = new URLSearchParams();
                if (result.value.code) {
                    params.append('code', result.value.code);
                } else if (result.value.all) {
                    params.append('all', '1');
                } else {
                    params.append('start_date', result.value.start_date);
                    params.append('end_date', result.value.end_date);
                }

                fetch('{{ route("admin.ticket.export-count") }}?' + params.toString())
                    .then(res => res.json())
                    .then(data => {
                        if (data.count === 0) {
                            Swal.fire('Tidak Ada Data', 'Tidak ada tiket yang ditemukan.', 'warning');
                        } else {
                            window.location.href = '{{ route("admin.ticket.export") }}?' + params.toString();
                        }
                    })
                    .catch(() => {
                        Swal.fire('Error', 'Gagal memeriksa data. Silakan coba lagi.', 'error');
                    });
            }
        });
    }

    //row click handler
    document.querySelectorAll('tr[data-url]').forEach(row => {
        row.addEventListener('click', function() {
            if (window.getSelection().toString().length > 0) return;

            window.location = this.dataset.url;
        });
    });
</script>
@endpush