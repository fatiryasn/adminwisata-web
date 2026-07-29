<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Affiliate;
use App\Models\AffiliatePoint;
use App\Models\Ticket;
use App\Models\TicketLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    //render tickets page
    public function index(Request $request)
    {
        //cards
        $total    = Ticket::count();
        $active   = Ticket::where('ticket_status', 'active')->count();
        $inactive = Ticket::whereIn('ticket_status', ['checked_out', 'expired', 'cancelled'])->count();

        //filters
        $search  = $request->input('search');
        $sort    = $request->input('sort', 'newest');
        $perPage = $request->input('per_page', 30);

        if (!in_array($perPage, [30, 50, 80])) {
            $perPage = 30;
        }

        $query = Ticket::with(['destination', 'affiliate']);

        //search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(code) LIKE ?', ['%' . strtolower($search) . '%'])
                    ->orWhereRaw('LOWER(customer_name) LIKE ?', ['%' . strtolower($search) . '%'])
                    ->orWhereRaw('LOWER(customer_phone) LIKE ?', ['%' . strtolower($search) . '%']);
            });
        }

        //sorting
        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'newest':
            default:
                $query->latest();
                break;
        }

        $tickets = $query->paginate($perPage)->withQueryString();

        return view('admin.ticket.index', compact(
            'total',
            'active',
            'inactive',
            'tickets',
            'search',
            'sort',
            'perPage'
        ));
    }

    //render detail page
    public function show($id)
    {
        $ticket = Ticket::with(['destination', 'affiliate'])->findOrFail($id);
        $logs = $ticket->logs()->latest()->paginate(15);

        return view('admin.ticket.show', compact('ticket', 'logs'));
    }

    //update status
    public function updateStatus(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        // No further actions allowed for checked_out or expired tickets
        if (in_array($ticket->ticket_status, ['checked_out', 'expired'])) {
            return back()->with('swal_error', 'Tiket tidak dapat diubah lagi.');
        }

        $action = $request->input('action');
        $old = $ticket->only(['ticket_status', 'payment_status']);

        switch ($action) {
            case 'mark_paid':
                if ($ticket->payment_status !== 'pending' || $ticket->ticket_status !== 'booked') {
                    return back()->with('swal_error', 'Aksi tidak valid. Hanya tiket BOOKED dengan pembayaran PENDING yang dapat ditandai PAID.');
                }

                DB::transaction(function () use ($ticket, $old) {
                    $ticket->update([
                        'payment_status'      => 'paid',
                        'payment_verified_at' => now(),
                        'payment_verified_by' => Auth::id(),
                        'ticket_status'       => 'booked',
                    ]);

                    TicketLog::create([
                        'ticket_id' => $ticket->id,
                        'action'    => 'Pembayaran dikonfirmasi (pending → paid).',
                        'changes'   => [
                            'old' => $old,
                            'new' => $ticket->only(['ticket_status', 'payment_status']),
                        ],
                    ]);

                    // affiliate point
                    if ($ticket->affiliate_id) {
                        $alreadyAwarded = AffiliatePoint::where('ticket_id', $ticket->id)
                            ->where('affiliate_id', $ticket->affiliate_id)
                            ->exists();
                        if (!$alreadyAwarded) {
                            AffiliatePoint::create([
                                'affiliate_id' => $ticket->affiliate_id,
                                'ticket_id'    => $ticket->id,
                                'points'       => 1,
                                'description'  => 'Poin dari tiket ' . $ticket->code,
                            ]);
                            Affiliate::where('id', $ticket->affiliate_id)->increment('total_points', 1);
                        }
                    }
                });

                $message = 'Pembayaran berhasil dikonfirmasi.';
                break;

            case 'mark_failed':
                if ($ticket->payment_status !== 'pending') {
                    return back()->with('swal_error', 'Hanya tiket dengan pembayaran PENDING yang dapat ditandai GAGAL.');
                }
                $ticket->update([
                    'payment_status' => 'failed',
                    'ticket_status'  => 'cancelled',
                ]);
                TicketLog::create([
                    'ticket_id' => $ticket->id,
                    'action'    => 'Pembayaran gagal (pending → failed). Tiket dibatalkan.',
                    'changes'   => [
                        'old' => $old,
                        'new' => $ticket->only(['ticket_status', 'payment_status']),
                    ],
                ]);
                $message = 'Pembayaran ditandai gagal.';
                break;

            case 'mark_refunded':
                // Refund only if ticket is NOT active or checked_out (i.e., booked, expired, or cancelled)
                if ($ticket->payment_status !== 'paid' || in_array($ticket->ticket_status, ['active', 'checked_out'])) {
                    return back()->with('swal_error', 'Tiket tidak dapat di‑refund pada status saat ini.');
                }
                $ticket->update([
                    'payment_status' => 'refunded',
                    'ticket_status'  => 'cancelled',
                ]);
                TicketLog::create([
                    'ticket_id' => $ticket->id,
                    'action'    => 'Pembayaran di-refund (paid → refunded). Tiket dibatalkan.',
                    'changes'   => [
                        'old' => $old,
                        'new' => $ticket->only(['ticket_status', 'payment_status']),
                    ],
                ]);
                $message = 'Tiket berhasil di‑refund dan dibatalkan.';
                break;

            case 'return_to_pending':
                if (!in_array($ticket->payment_status, ['failed', 'refunded'])) {
                    return back()->with('swal_error', 'Hanya tiket dengan status pembayaran FAILED atau REFUNDED yang dapat dikembalikan ke PENDING.');
                }
                $ticket->update([
                    'payment_status' => 'pending',
                    'ticket_status'  => 'booked',
                ]);
                TicketLog::create([
                    'ticket_id' => $ticket->id,
                    'action'    => 'Status dikembalikan ke pending (' . $old['payment_status'] . ' → pending).',
                    'changes'   => [
                        'old' => $old,
                        'new' => $ticket->only(['ticket_status', 'payment_status']),
                    ],
                ]);
                $message = 'Status tiket dikembalikan ke PENDING.';
                break;

            default:
                return back()->with('swal_error', 'Aksi tidak dikenali.');
        }

        return redirect()->route('admin.ticket.show', $ticket->id)
            ->with('swal_success', $message);
    }

    //mark as checked-in
    public function checkIn($id)
    {
        $ticket = Ticket::findOrFail($id);

        if ($ticket->ticket_status !== 'booked' || $ticket->payment_status !== 'paid') {
            return back()->with('swal_error', 'Hanya tiket dengan status BOOKED & PAID yang dapat check‑in.');
        }

        $old = $ticket->only(['ticket_status']);

        $ticket->update([
            'ticket_status'  => 'active',
            'checked_in_at'  => now(),
        ]);

        TicketLog::create([
            'ticket_id' => $ticket->id,
            'action'    => 'Check‑in tiket via admin (booked → active).',
            'changes'   => [
                'old' => $old,
                'new' => $ticket->only(['ticket_status']),
            ],
        ]);

        return redirect()->route('admin.ticket.show', $ticket->id)
            ->with('swal_success', 'Tiket berhasil check‑in (aktif).');
    }

    //mark as checked-out
    public function checkOut($id)
    {
        $ticket = Ticket::findOrFail($id);

        if ($ticket->ticket_status !== 'active' || $ticket->payment_status !== 'paid') {
            return back()->with('swal_error', 'Hanya tiket aktif dengan status PAID yang dapat check‑out.');
        }

        $old = $ticket->only(['ticket_status']);

        $ticket->update([
            'ticket_status' => 'checked_out',
            'checked_out_at' => now(),
        ]);

        TicketLog::create([
            'ticket_id' => $ticket->id,
            'action'    => 'Check‑out tiket via admin (active → checked_out).',
            'changes'   => [
                'old' => $old,
                'new' => ['ticket_status' => 'checked_out'],
            ],
        ]);

        return redirect()->route('admin.ticket.show', $ticket->id)
            ->with('swal_success', 'Tiket berhasil check‑out.');
    }

    //update note
    public function updateNotes(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        $request->validate([
            'notes' => ['nullable', 'string'],
        ]);

        $ticket->update(['notes' => $request->notes]);

        return redirect()->route('admin.ticket.show', $ticket->id)
            ->with('swal_success', 'Catatan berhasil diperbarui.');
    }

    //expire pending ticket
    public static function expirePendingTickets()
    {
        $tickets = Ticket::where('payment_status', 'pending')
            ->where('ticket_status', 'booked')
            ->where('created_at', '<', now()->subHours(24))
            ->get();

        foreach ($tickets as $ticket) {
            $old = $ticket->only(['ticket_status', 'payment_status']);
            $ticket->update([
                'payment_status' => 'failed',
                'ticket_status'  => 'expired',
            ]);

            TicketLog::create([
                'ticket_id' => $ticket->id,
                'action'    => 'Tiket kedaluwarsa (24 jam tanpa pembayaran).',
                'changes'   => [
                    'old' => $old,
                    'new' => $ticket->only(['ticket_status', 'payment_status']),
                ]
            ]);
        }
    }

    //export count
    public function exportCount(Request $request)
    {
        $code  = $request->input('code');
        $start = $request->input('start_date');
        $end   = $request->input('end_date');
        $all   = $request->boolean('all');

        $query = Ticket::query();

        if ($code) {
            $query->where('code', $code);
        } elseif (!$all && $start && $end) {
            $query->whereBetween('created_at', [$start, $end . ' 23:59:59']);
        }

        return response()->json(['count' => $query->count()]);
    }

    //export csv
    public function exportCsv(Request $request)
    {
        $code  = $request->input('code');
        $start = $request->input('start_date');
        $end   = $request->input('end_date');
        $all   = $request->boolean('all');

        $query = Ticket::with(['destination', 'cottage', 'affiliate']);

        if ($code) {
            $query->where('code', $code);
        } elseif (!$all && $start && $end) {
            $query->whereBetween('created_at', [$start, $end . ' 23:59:59']);
        }

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="tiket_' . now()->format('Ymd_His') . '.csv"',
        ];

        $columns = [
            'Kode',
            'Destinasi',
            'Alamat Destinasi',
            'Nama Pelanggan',
            'No. Telp',
            'Email',
            'Detail Pesanan',
            'Tgl Kedatangan',
            'Tgl Kepulangan',
            'Harga Tiket',
            'Status Pembayaran',
            'Status Tiket',
            'Verifikasi Pembayaran',
            'Check‑in',
            'Check‑out',
            'Pondok',
            'Sumber Referral',
            'Kode Afiliasi',
            'Catatan',
            'Dibuat',
            'Diperbarui',
        ];

        return response()->stream(function () use ($query, $columns) {
            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($output, $columns);

            foreach ($query->cursor() as $t) {
                $phone   = "\t" . $t->customer_phone;
                $detail  = $t->customer_destination_detail
                    ? str_replace("\n", '; ', $t->customer_destination_detail) : '-';
                $visit   = $t->visit_date?->format('j M Y');
                $depart  = $t->departure_date?->format('j M Y');
                $price   = ($t->ticket_price > 0) ? 'Rp ' . number_format($t->ticket_price, 0, ',', '.') : '-';
                $verif   = $t->payment_verified_at
                    ? "\t" . $t->payment_verified_at->setTimezone('Asia/Jakarta')->format('j M Y H:i') : '-';
                $ci      = $t->checked_in_at
                    ? "\t" . $t->checked_in_at->setTimezone('Asia/Jakarta')->format('j M Y H:i') : '-';
                $co      = $t->checked_out_at
                    ? "\t" . $t->checked_out_at->setTimezone('Asia/Jakarta')->format('j M Y H:i') : '-';
                $created = "\t" . $t->created_at->setTimezone('Asia/Jakarta')->format('j M Y H:i');
                $updated = "\t" . $t->updated_at->setTimezone('Asia/Jakarta')->format('j M Y H:i');
                $notes   = $t->notes
                    ? trim(preg_replace('/\s+/', ' ', str_replace(["\r\n", "\r", "\n"], ' - ', $t->notes)))
                    : '-';

                fputcsv($output, [
                    $t->code,
                    $t->destination->name ?? '-',
                    $t->destination->address ?? '-',
                    $t->customer_name,
                    $phone,
                    $t->customer_email ?: '-',
                    $detail,
                    $visit ?: '-',
                    $depart ?: '-',
                    $price,
                    $t->payment_status,
                    $t->ticket_status,
                    $verif,
                    $ci,
                    $co,
                    $t->cottage?->name ?: '-',
                    $t->referral_source ?: '-',
                    $t->affiliate?->code ?: '-',
                    $notes,
                    $created,
                    $updated,
                ]);
            }
            fclose($output);
        }, 200, $headers);
    }
}
