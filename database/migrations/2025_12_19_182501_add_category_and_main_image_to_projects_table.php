<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {

            // ✅ category
            if (!Schema::hasColumn('projects', 'category')) {
                $table->string('category', 100)->nullable()->after('description');
            }

            // ✅ main_image (لصور متعددة) نفضل JSON
            if (!Schema::hasColumn('projects', 'main_image')) {
                $table->json('main_image')->nullable()->after('category');
            } else {
                // إذا العمود موجود من قبل وكان string/text، خلّيه TEXT على الأقل لتخزين JSON بدون مشاكل
                // (تغيير النوع إلى JSON يحتاج خطوات إضافية في بعض البيئات)
                $table->text('main_image')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'category')) {
                $table->dropColumn('category');
            }

            // لا نحذف main_image لأن ممكن يكون مستخدم سابقاً
            // إذا تبغى حذفه فعلاً قلّي
        });
    }
};