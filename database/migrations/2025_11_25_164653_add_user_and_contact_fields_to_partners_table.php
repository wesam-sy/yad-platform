<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            // ربط بالشخص المستخدم
            $table->foreignId('user_id')->nullable()
                  ->after('id')
                  ->constrained('users')
                  ->nullOnDelete();

            $table->string('contact_person', 255)->nullable()->after('name');
            $table->string('whatsapp', 50)->nullable()->after('phone');
            $table->string('address', 255)->nullable()->after('email');
            $table->text('admin_notes')->nullable()->after('description');

            $table->boolean('is_approved')->default(false)->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn([
                'contact_person',
                'whatsapp',
                'address',
                'admin_notes',
                'is_approved',
            ]);
        });
    }
};