<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Madrasa module: classes, students, hifz progress, fees. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('madrasa_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mosque_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('teacher_name')->nullable();
            $table->string('schedule')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->string('level')->nullable(); // beginner|intermediate|advanced
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mosque_id')->constrained()->cascadeOnDelete();
            $table->foreignId('madrasa_class_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('member_id')->nullable()->constrained()->nullOnDelete();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('gender')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('guardian_name')->nullable();
            $table->string('guardian_phone')->nullable();
            $table->date('enrolled_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('hifz_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mosque_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('surah')->nullable();
            $table->unsignedInteger('ayah_from')->nullable();
            $table->unsignedInteger('ayah_to')->nullable();
            $table->unsignedInteger('juz')->nullable();
            $table->string('status')->default('memorizing'); // memorizing|revising|completed
            $table->date('assessed_on')->nullable();
            $table->string('grade')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('madrasa_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mosque_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('period')->nullable(); // e.g. 2026-06 or Term 1
            $table->date('due_on')->nullable();
            $table->date('paid_on')->nullable();
            $table->string('status')->default('pending'); // pending|paid|overdue
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('madrasa_fees');
        Schema::dropIfExists('hifz_progress');
        Schema::dropIfExists('students');
        Schema::dropIfExists('madrasa_classes');
    }
};
