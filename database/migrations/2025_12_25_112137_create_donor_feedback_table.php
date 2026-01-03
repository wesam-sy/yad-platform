<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('donor_feedback', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('rating')->nullable(); // 1..5
            $table->text('message')->nullable();

            // اختياري: اربط التقييم بمشروع أو تبرع
            $table->foreignId('project_id')->nullable()
                ->constrained('projects')
                ->nullOnDelete();

            $table->foreignId('donation_id')->nullable()
                ->constrained('donations')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donor_feedback');
    }
};