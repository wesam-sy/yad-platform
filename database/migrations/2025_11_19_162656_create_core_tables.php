<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
    $table->string('phone', 30)->nullable()->after('password');
    $table->string('national_id', 50)->nullable()->after('phone');
    $table->text('address')->nullable()->after('national_id');
    $table->string('status', 20)->default('active')->after('address');
});
        /**
         * DONORS TABLE
         */
        Schema::create('donors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->string('preferred_donation_type', 50)->nullable(); // project, tools, emergency...
            $table->boolean('is_recurring_donor')->default(false);
            $table->text('notes')->nullable();
        });

        /**
         * BENEFICIARIES TABLE
         */
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->integer('family_members_count')->nullable();
            $table->decimal('monthly_income', 10, 2)->nullable();
            $table->string('employment_status', 50)->nullable(); // unemployed, part_time, ...
            $table->integer('priority_score')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('created_at')->nullable();
        });

        /**
         * PROJECT_TYPES TABLE
         */
        Schema::create('project_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->text('description')->nullable();
        });

        /**
         * DONATION_TYPES TABLE
         */
        Schema::create('donation_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100); // project_support, emergency, tools, training, monthly
            $table->text('description')->nullable();
        });

        /**
         * TRAININGS TABLE (اختياري)
         */
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('provider_name', 255)->nullable();
            $table->string('location', 255)->nullable();
            $table->string('platform', 255)->nullable(); // لو أونلاين
            $table->decimal('cost', 10, 2)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
        });

        /**
         * CASES TABLE (REQUESTS)
         */
        Schema::create('cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beneficiary_id')
                ->constrained('beneficiaries')
                ->onDelete('cascade');

            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->string('requested_type', 50); // money, tools, training, mixed
            $table->decimal('estimated_cost', 10, 2)->nullable();
            $table->string('status', 50)->default('pending'); // pending, under_review, approved, ...

            $table->timestamps();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
        });

        /**
         * CASE_EVALUATIONS TABLE
         */
        Schema::create('case_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')
                ->constrained('cases')
                ->onDelete('cascade');

            $table->foreignId('evaluator_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->integer('economic_score')->nullable();
            $table->integer('social_score')->nullable();
            $table->string('urgency_level', 20)->nullable(); // low, medium, high
            $table->string('final_recommendation', 50)->nullable(); // approve, reject, need_more_info
            $table->text('notes')->nullable();

            $table->timestamp('created_at')->nullable();
        });

        /**
         * PROJECTS TABLE
         */
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('beneficiary_id')
                ->constrained('beneficiaries')
                ->onDelete('cascade');

            $table->foreignId('case_id')
                ->nullable()
                ->constrained('cases')
                ->nullOnDelete();

            $table->foreignId('project_type_id')
                ->nullable()
                ->constrained('project_types')
                ->nullOnDelete();

            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->string('location', 255)->nullable();
            $table->decimal('total_budget', 10, 2)->nullable();
            $table->string('status', 50)->default('planned'); // planned, in_progress, completed, failed, on_hold

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->timestamps();
        });

        /**
         * DONATIONS TABLE
         */
        Schema::create('donations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('donor_id')
                ->constrained('donors')
                ->onDelete('cascade');

            $table->foreignId('donation_type_id')
                ->constrained('donation_types')
                ->restrictOnDelete();

            $table->foreignId('project_id')
                ->nullable()
                ->constrained('projects')
                ->nullOnDelete();

            $table->decimal('amount', 10, 2);
            $table->boolean('is_recurring')->default(false);

            $table->string('status', 50)->default('pending_payment'); // pending_payment, paid, allocated, canceled, refunded
            $table->string('payment_method', 50)->nullable(); // bank_transfer, online, cash, ...
            $table->string('payment_reference', 150)->nullable();
            $table->date('donation_date')->nullable();

            $table->timestamps();
        });

        /**
         * DONATION_ITEMS TABLE
         */
        Schema::create('donation_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('donation_id')
                ->constrained('donations')
                ->onDelete('cascade');

            $table->string('description', 255); // e.g. sewing machine
            $table->integer('quantity')->default(1);
            $table->decimal('unit_cost', 10, 2)->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();
            $table->string('invoice_number', 100)->nullable();
            $table->date('purchase_date')->nullable();
        });

        /**
         * REPORTS TABLE
         */
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('donation_id')
                ->nullable()
                ->constrained('donations')
                ->nullOnDelete();

            $table->foreignId('project_id')
                ->nullable()
                ->constrained('projects')
                ->nullOnDelete();

            $table->foreignId('beneficiary_id')
                ->nullable()
                ->constrained('beneficiaries')
                ->nullOnDelete();

            $table->string('title', 255);
            $table->text('summary')->nullable();
            $table->decimal('total_spent', 10, 2)->nullable();
            $table->string('project_status_at_report', 50)->nullable();
            $table->date('report_date')->nullable();

            $table->foreignId('generated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });

        /**
         * REPORT_ATTACHMENTS TABLE
         */
        Schema::create('report_attachments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('report_id')
                ->constrained('reports')
                ->onDelete('cascade');

            $table->string('file_url', 255);
            $table->string('file_type', 50)->nullable(); // image, video, pdf, invoice
            $table->string('description', 255)->nullable();
            $table->timestamp('uploaded_at')->nullable();
        });

        /**
         * NOTIFICATIONS_CUSTOM TABLE
         * (سميناه كذا عشان ما يتعارض مع جدول notifications الافتراضي حق لارفيل)
         */
        Schema::create('notifications_custom', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->string('title', 255);
            $table->text('message');
            $table->string('type', 50)->nullable(); // donation_update, project_update, report_ready, system
            $table->boolean('is_read')->default(false);
            $table->timestamp('created_at')->nullable();
        });

        /**
         * AUDIT_LOGS TABLE
         */
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('action', 50); // create, update, delete, approve, reject, login, ...
            $table->string('entity_type', 100); // Donation, Project, Case, User, Report, ...
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        /**
         * BENEFICIARY_TRAININGS TABLE (اختياري)
         */
        Schema::create('beneficiary_trainings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('beneficiary_id')
                ->constrained('beneficiaries')
                ->onDelete('cascade');

            $table->foreignId('training_id')
                ->constrained('trainings')
                ->onDelete('cascade');

            $table->foreignId('sponsor_donation_id')
                ->nullable()
                ->constrained('donations')
                ->nullOnDelete();

            $table->string('status', 50)->nullable(); // enrolled, completed, dropped
            $table->string('certificate_url', 255)->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        // drop in reverse order of creation (لتجنّب مشاكل الـ FK)
        Schema::dropIfExists('beneficiary_trainings');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('notifications_custom');
        Schema::dropIfExists('report_attachments');
        Schema::dropIfExists('reports');
        Schema::dropIfExists('donation_items');
        Schema::dropIfExists('donations');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('case_evaluations');
        Schema::dropIfExists('cases');
        Schema::dropIfExists('trainings');
        Schema::dropIfExists('donation_types');
        Schema::dropIfExists('project_types');
        Schema::dropIfExists('beneficiaries');
        Schema::dropIfExists('donors');
        Schema::dropIfExists('users');
        Schema::table('users', function (Blueprint $table) {
    $table->dropColumn(['phone', 'national_id', 'address', 'status']);
});
    }
};