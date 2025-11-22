<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('provider')->nullable()->after('payment_method');
            $table->string('provider_ref')->nullable()->after('provider');
            $table->text('qr_string')->nullable()->after('provider_ref');
            $table->text('qr_url')->nullable()->after('qr_string');
            $table->string('gateway_status')->nullable()->after('qr_url');
            $table->timestamp('paid_at')->nullable()->after('gateway_status');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['provider', 'provider_ref', 'qr_string', 'qr_url', 'gateway_status', 'paid_at']);
        });
    }
};
