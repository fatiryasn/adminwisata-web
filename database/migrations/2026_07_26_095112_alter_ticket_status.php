<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add the new ENUM values while keeping the old ones.
        //    This makes 'booked' and 'checked_out' valid for the updates below.
        DB::statement("ALTER TABLE tickets 
            MODIFY COLUMN ticket_status 
            ENUM('active','checked_in','expired','cancelled','booked','checked_out') 
            NOT NULL DEFAULT 'booked'");

        // 2. Update existing rows (order matters!)
        //    a) Old 'active' -> 'booked'
        DB::table('tickets')
            ->where('ticket_status', 'active')
            ->update(['ticket_status' => 'booked']);

        //    b) Old 'checked_in' -> 'active' (new meaning)
        DB::table('tickets')
            ->where('ticket_status', 'checked_in')
            ->update(['ticket_status' => 'active']);

        // 3. Remove the now unused 'checked_in' value from the ENUM
        DB::statement("ALTER TABLE tickets 
            MODIFY COLUMN ticket_status 
            ENUM('booked','active','checked_out','cancelled','expired') 
            NOT NULL DEFAULT 'booked'");

        // 4. Add the check constraint (optional but recommended)
        DB::statement("ALTER TABLE tickets ADD CONSTRAINT chk_ticket_payment_status CHECK (
            (ticket_status = 'booked'     AND payment_status IN ('pending','paid'))
            OR (ticket_status = 'active'     AND payment_status = 'paid')
            OR (ticket_status = 'checked_out' AND payment_status = 'paid')
            OR (ticket_status = 'cancelled'   AND payment_status IN ('failed','refunded'))
            OR (ticket_status = 'expired'     AND payment_status = 'failed')
        )");
    }

    public function down(): void
    {
        // Remove the constraint
        DB::statement("ALTER TABLE tickets DROP CHECK chk_ticket_payment_status");

        // Reverse the data mapping (best effort)
        DB::table('tickets')->where('ticket_status', 'booked')->update(['ticket_status' => 'active']);
        DB::table('tickets')->where('ticket_status', 'active')->update(['ticket_status' => 'checked_in']);
        DB::table('tickets')->where('ticket_status', 'checked_out')->update(['ticket_status' => 'active']);

        // Revert to original ENUM
        DB::statement("ALTER TABLE tickets 
            MODIFY COLUMN ticket_status 
            ENUM('active','checked_in','expired','cancelled') 
            NOT NULL DEFAULT 'active'");
    }
};
