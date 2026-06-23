<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Services module: janazah (funeral), nikah (marriage), certificates. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('janazahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mosque_id')->constrained()->cascadeOnDelete();
            $table->string('deceased_name');
            $table->string('gender')->nullable();
            $table->date('date_of_death')->nullable();
            $table->date('date_of_burial')->nullable();
            $table->unsignedInteger('age')->nullable();
            $table->string('burial_location')->nullable();
            $table->string('next_of_kin')->nullable();
            $table->string('contact_phone')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('nikahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mosque_id')->constrained()->cascadeOnDelete();
            $table->string('groom_name');
            $table->string('bride_name');
            $table->date('nikah_date');
            $table->string('wali_name')->nullable();
            $table->decimal('mahr_amount', 12, 2)->nullable();
            $table->string('witness1')->nullable();
            $table->string('witness2')->nullable();
            $table->string('officiant')->nullable();
            $table->string('certificate_no')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mosque_id')->constrained()->cascadeOnDelete();
            $table->foreignId('member_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type')->default('membership'); // reverter|marriage|membership|zakat|other
            $table->string('recipient_name');
            $table->date('issued_on');
            $table->string('reference_no')->nullable();
            $table->text('details')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('nikahs');
        Schema::dropIfExists('janazahs');
    }
};
