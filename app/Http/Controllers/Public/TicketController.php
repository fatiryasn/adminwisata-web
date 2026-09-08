<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Affiliate;
use App\Models\Cottage;
use App\Models\Destination;
use App\Models\Setting;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    //render buy ticket page
    // public function create($slug)
    // {
    //     $destination = Destination::with(['cottages' => function ($q) {
    //         $q->with(['tickets' => function ($q) {
    //             $q->whereNotIn('ticket_status', ['cancelled', 'expired'])
    //                 ->select('id', 'cottage_id', 'visit_date', 'departure_date');
    //         }]);
    //     }])->where('slug', $slug)->where('status', 'active')->firstOrFail();

    //     $refCode = request()->query('ref') ?: session()->get('affiliate_ref');
    //     $affiliate = null;
    //     if ($refCode) {
    //         $affiliate = Affiliate::where('code', strtoupper($refCode))->first();
    //     }

    //     return view('landing.destination-buy', compact('destination', 'affiliate'));
    // }

    //render buy ticket page
    public function create($slug)
    {
        // [LOAD DESTINATION BY SLUG]
        $destination = Destination::with(['cottages' => function ($q) {
            $q->with(['tickets' => function ($q) {
                $q->whereNotIn('ticket_status', ['cancelled', 'expired'])
                    ->select('id', 'cottage_id', 'visit_date', 'departure_date');
            }]);
        }])
            ->where('status', 'active')
            ->where('slug', $slug)
            ->firstOrFail();

        $refCode = request()->query('ref') ?: session()->get('affiliate_ref');
        $affiliate = null;
        if ($refCode) {
            $affiliate = Affiliate::where('code', strtoupper($refCode))->first();
        }

        return view('landing.destination-buy', compact('destination', 'affiliate'));
    }

    //insert new ticket
    public function store(Request $request, $slug)
    {
        $destination = Destination::with('cottages')->where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        $hasCottages = $destination->cottages->isNotEmpty();

        //validate fields
        $rules = [
            'customer_name'    => ['required', 'string', 'max:100'],
            'customer_email'   => ['nullable', 'email', 'max:150'],
            'customer_phone'   => ['required', 'string', 'max:20'],
            'visit_date'       => ['required', 'date', 'after_or_equal:today'],
            'departure_date'   => ['required', 'date', 'after_or_equal:visit_date'],
            'referral_sources' => ['nullable', 'array'],
            'affiliate_code'   => ['nullable', 'string'],

            'guestCount'         => ['nullable', 'integer', 'min:1'],
            'childCount'         => ['nullable', 'integer', 'min:0'],
            'disabledCount'      => ['nullable', 'integer', 'min:0'],
            'isCommunityOrEvent' => ['nullable', 'in:true,false,1,0'],
            'vehicleInfo'        => ['nullable', 'string', 'max:500'],
            'facilityRequest'    => ['nullable', 'string', 'max:2000'],
            'menuRequest'        => ['nullable', 'string', 'max:2000'],
            'additionalNotes'    => ['nullable', 'string', 'max:1000'],
        ];

        if ($hasCottages) {
            $rules['cottage_id'] = ['required', 'exists:cottages,id'];
        } else {
            $rules['cottage_id'] = ['nullable'];
            $rules['guestCount']         = ['required', 'integer', 'min:1'];
            $rules['childCount']         = ['required', 'integer', 'min:0'];
            $rules['disabledCount']      = ['required', 'integer', 'min:0'];
            $rules['isCommunityOrEvent'] = ['required', 'in:true,false,1,0'];
            $rules['vehicleInfo']        = ['required', 'string', 'max:500'];
            $rules['facilityRequest']    = ['required', 'string', 'max:2000'];
            $rules['menuRequest']        = ['required', 'string', 'max:2000'];
            $rules['customer_destination_detail'] = ['nullable', 'string', 'max:4000'];
        }

        $validated = $request->validate($rules);

        //build customer detail string
        $guestCount = $validated['guestCount'] ?? 0;
        $childCount = $validated['childCount'] ?? 0;
        $disabledCount = $validated['disabledCount'] ?? 0;
        $isCommunity = $request->boolean('isCommunityOrEvent') ? 'Ya' : 'Tidak';
        $vehicle = $validated['vehicleInfo'] ?? '';
        $facility = $validated['facilityRequest'] ?? '';
        $menu = $validated['menuRequest'] ?? '';
        $notes = $validated['additionalNotes'] ?? '';

        $detail = "Jumlah tamu: Dewasa $guestCount, Anak $childCount, Difabel $disabledCount\n";
        $detail .= "Komunitas/Event: $isCommunity\n";
        if (!empty($vehicle)) $detail .= "Kendaraan: $vehicle\n";
        if (!empty($facility)) $detail .= "Fasilitas: $facility\n";
        if (!empty($menu)) $detail .= "Menu: $menu\n";
        if (!empty($notes)) $detail .= "Catatan: $notes\n";

        $validated['customer_destination_detail'] = $detail;

        //cottage
        $cottage = null;
        if ($hasCottages && $request->filled('cottage_id')) {
            $cottage = Cottage::findOrFail($validated['cottage_id']);
            if ($cottage->destination_id != $destination->id) {
                return back()->withErrors(['cottage_id' => 'Pondok tidak valid untuk destinasi ini.'])->withInput();
            }
        }

        //affiliate
        $referralSources = $request->has('referral_sources') ? implode(',', $request->referral_sources) : null;
        $affiliateId = null;
        if ($request->filled('affiliate_code')) {
            $affiliate = Affiliate::where('code', strtoupper($request->affiliate_code))->first();
            if ($affiliate) {
                $affiliateId = $affiliate->id;
                $referralSources = $referralSources ? $referralSources . ',Afiliasi' : 'Afiliasi';
            }
        }

        $code = $this->generateUniqueTicketCode();

        $ticket = Ticket::create([
            'code'            => $code,
            'destination_id'  => $destination->id,
            'cottage_id'      => $cottage ? $cottage->id : null,
            'affiliate_id'    => $affiliateId,
            'customer_name'   => $validated['customer_name'],
            'customer_email'  => $validated['customer_email'] ?? null,
            'customer_phone'  => $validated['customer_phone'],
            'customer_destination_detail' => $validated['customer_destination_detail'],
            'visit_date'      => $validated['visit_date'],
            'departure_date'  => $validated['departure_date'],
            'referral_source' => $referralSources,
            'ticket_price'    => $cottage ? $cottage->price : 0,
            'payment_status'  => 'pending',
            'ticket_status'   => 'booked',
        ]);

        session()->flash('ticket_success_id', $ticket->id);
        session()->forget('affiliate_ref');

        return redirect()->route('destinations.tickets.success');
    }

    //render success page
    public function success()
    {
        $ticketId = session()->pull('ticket_success_id');
        if (!$ticketId) {
            return redirect()->route('destinations.index');
        }

        $ticket = Ticket::with('destination')->findOrFail($ticketId);
        $whatsappNumber = Setting::where('key', 'whatsapp_number')->value('value') ?? '6281234567890';

        return view('landing.destination-buy-success', compact('ticket', 'whatsappNumber'));
    }

    //HELPER: generate ticket code
    private function generateUniqueTicketCode(): string
    {
        do {
            $code = strtoupper('TKT-' . Str::random(8));
        } while (Ticket::where('code', $code)->exists());

        return $code;
    }
}
