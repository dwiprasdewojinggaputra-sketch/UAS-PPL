<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add columns to users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('siswa')->after('email'); // admin, guru, siswa
            $table->string('phone')->nullable()->after('role');
            $table->string('avatar')->nullable()->after('phone');
            $table->text('bio')->nullable()->after('avatar');
        });

        // 2. Categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->string('badge_color')->default('blue');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 3. Teachers / Instructors
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('title'); // e.g. "S.Pd., M.Si."
            $table->string('specialty'); // e.g. "Master Tutor Matematika & Fisika"
            $table->string('university'); // e.g. "Alumni ITB & UI"
            $table->string('photo')->nullable();
            $table->text('bio');
            $table->decimal('rating', 3, 2)->default(4.90);
            $table->integer('experience_years')->default(5);
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });

        // 4. Courses
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('level'); // SD, SMP, SMA, UTBK/SNBT, Kedinasan, Umum
            $table->text('short_description');
            $table->longText('description');
            $table->unsignedBigInteger('price')->default(0); // in Rupiah, 0 = Gratis
            $table->unsignedBigInteger('discount_price')->nullable();
            $table->string('duration')->default('3 Bulan'); // e.g. "3 Bulan (24 Sesi)"
            $table->integer('total_sessions')->default(24);
            $table->string('thumbnail')->nullable();
            $table->decimal('rating', 3, 1)->default(0.0);
            $table->json('features')->nullable(); // list of perks
            $table->json('objectives')->nullable(); // learning goals
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_published')->default(true);
            $table->boolean('is_registration_closed')->default(false);
            $table->timestamps();
        });

        // 5. Course Lessons / Syllabus
        Schema::create('course_lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('section_name')->default('Modul Utama');
            $table->string('title');
            $table->string('duration')->default('90 Menit');
            $table->integer('order_index')->default(1);
            $table->boolean('is_preview')->default(false);
            $table->timestamps();
        });

        // 6. Articles / Berita & Pengumuman
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Tips Belajar');
            $table->string('thumbnail')->nullable();
            $table->text('excerpt');
            $table->longText('content');
            $table->string('author_name')->default('Tim Edukasi Cendekia');
            $table->string('reading_time')->default('5 menit baca');
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        // 7. Testimonials
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('achievement'); // e.g. "Lolos Kedokteran UI 2025"
            $table->string('school_origin'); // e.g. "SMAN 8 Jakarta"
            $table->string('photo')->nullable();
            $table->text('quote');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->timestamps();
        });

        // 8. FAQs
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->string('category')->default('Umum');
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });

        // 9. Contact Messages
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        // 10. Enrollments (Connecting users and courses)
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('status')->default('active'); // pending, active, completed
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('course_lessons');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('categories');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'avatar', 'bio']);
        });
    }
};
