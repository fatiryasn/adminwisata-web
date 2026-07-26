<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add the checked_out_at column
        Schema::table('tickets', function (Blueprint $table) {
            $table->timestamp('checked_out_at')->nullable()->after('checked_in_at');
        });

        // 2. Remove the payment_verified_by foreign key and column
        Schema::table('tickets', function (Blueprint $table) {
            // Drop the foreign key constraint
            $table->dropForeign(['payment_verified_by']);
            // Drop the column
            $table->dropColumn('payment_verified_by');
        });
    }

    public function down(): void
    {
        // 1. Re-add the payment_verified_by column and foreign key
        Schema::table('tickets', function (Blueprint $table) {
            $table->uuid('payment_verified_by')->nullable()->after('payment_verified_at');
            $table->foreign('payment_verified_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });

        // 2. Drop the checked_out_at column
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn('checked_out_at');
        });
    }
};
