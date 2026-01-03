<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {

            // ============ Shared / Payment ============
            if (!Schema::hasColumn('donations', 'payment_method')) {
                $table->string('payment_method')->nullable(); // local_wallet | international
            }

            if (!Schema::hasColumn('donations', 'status')) {
                $table->string('status')->default('pending')->index(); // pending | paid | failed | pending_manual
            }

            if (!Schema::hasColumn('donations', 'paid_at')) {
                $table->timestamp('paid_at')->nullable();
            }

            // ============ Local wallets ============
            if (!Schema::hasColumn('donations', 'wallet_provider')) {
                $table->string('wallet_provider')->nullable(); // jib | onecash | ...
            }

            if (!Schema::hasColumn('donations', 'wallet_phone')) {
                $table->string('wallet_phone')->nullable();
            }

            if (!Schema::hasColumn('donations', 'payment_reference')) {
                $table->string('payment_reference')->nullable();
            }

            // ============ International / Stripe ============
            if (!Schema::hasColumn('donations', 'gateway')) {
                $table->string('gateway')->nullable(); // stripe | paypal | ...
            }

            if (!Schema::hasColumn('donations', 'stripe_session_id')) {
                $table->string('stripe_session_id')->nullable()->index();
            }

            if (!Schema::hasColumn('donations', 'stripe_payment_intent')) {
                $table->string('stripe_payment_intent')->nullable()->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {

            // احذف فقط الأعمدة التي قد نكون أضفناها
            $cols = [
                'wallet_provider',
                'wallet_phone',
                'payment_reference',
                'gateway',
                'stripe_session_id',
                'stripe_payment_intent',
                'status',
                'paid_at',
            ];

            foreach ($cols as $col) {
                if (Schema::hasColumn('donations', $col)) {
                    $table->dropColumn($col);
                }
            }

            // لا نحذف payment_method هنا احتياطاً لأنه موجود أصلاً عندك
        });
    }
};