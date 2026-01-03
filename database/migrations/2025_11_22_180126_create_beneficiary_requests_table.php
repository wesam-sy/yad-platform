<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beneficiary_requests', function (Blueprint $table) {
            $table->id();

            // بيانات التواصل الأساسية
            $table->string('name', 255);
            $table->string('phone', 30)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('national_id', 50)->nullable();

            $table->string('city', 100)->nullable();
            $table->string('address', 255)->nullable();

            // بيانات الحالة
            $table->integer('family_members_count')->nullable();
            $table->decimal('monthly_income', 10, 2)->nullable();
            $table->string('employment_status', 50)->nullable(); // عاطل، يعمل جزئياً، ...

            // نوع الطلب
            $table->string('request_type', 50); // money, project, tools, training, other

            $table->text('description')->nullable(); // وصف الحالة

            // حالة الطلب في النظام
            $table->string('status', 30)->default('pending'); 
            // pending, under_review, approved, rejected

            // ملاحظات الأدمن
            $table->text('admin_notes')->nullable();

            // من عالج الطلب (الأدمن)
            $table->foreignId('handled_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('handled_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beneficiary_requests');
    }
};