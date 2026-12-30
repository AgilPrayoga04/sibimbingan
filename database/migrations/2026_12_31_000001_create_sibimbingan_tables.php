<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('theses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('supervisor_id')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->string('topic_area', 100)->default('Sistem Informasi');
            $table->string('academic_year', 20)->default('2026/2027');
            $table->enum('status', ['proposal', 'bimbingan', 'siap_sidang', 'lulus'])->default('bimbingan')->index();
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->timestamps();

            $table->unique('student_id');
        });

        Schema::create('thesis_chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('thesis_id')->constrained('theses')->cascadeOnDelete();
            $table->string('chapter_code', 20);
            $table->string('chapter_name', 120);
            $table->unsignedTinyInteger('order_index');
            $table->enum('status', ['belum', 'diajukan', 'revisi', 'disetujui'])->default('belum')->index();
            $table->string('document_url')->nullable();
            $table->text('student_note')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->unique(['thesis_id', 'chapter_code']);
        });

        Schema::create('guidance_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('thesis_id')->constrained('theses')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('supervisor_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('scheduled_at')->index();
            $table->enum('mode', ['offline', 'online'])->default('offline');
            $table->string('location_or_link')->nullable();
            $table->string('agenda');
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'selesai'])->default('menunggu')->index();
            $table->text('lecturer_note')->nullable();
            $table->timestamps();
        });

        Schema::create('guidance_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('thesis_id')->constrained('theses')->cascadeOnDelete();
            $table->foreignId('schedule_id')->nullable()->constrained('guidance_schedules')->nullOnDelete();
            $table->foreignId('chapter_id')->nullable()->constrained('thesis_chapters')->nullOnDelete();
            $table->unsignedSmallInteger('session_number');
            $table->date('meeting_date');
            $table->text('discussion_summary');
            $table->text('action_items')->nullable();
            $table->boolean('verified_by_lecturer')->default(false)->index();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapter_id')->constrained('thesis_chapters')->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->string('version_label', 20)->default('v1.0');
            $table->text('notes');
            $table->enum('status', ['open', 'resolved'])->default('open')->index();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revisions');
        Schema::dropIfExists('guidance_logs');
        Schema::dropIfExists('guidance_schedules');
        Schema::dropIfExists('thesis_chapters');
        Schema::dropIfExists('theses');
    }
};
