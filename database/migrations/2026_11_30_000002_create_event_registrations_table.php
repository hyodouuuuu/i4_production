<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id('id_registration');
            $table->foreignId('event_id')->constrained('events', 'id_event')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('registration_code')->unique();
            $table->string('name');
            $table->string('email');
            $table->string('institution')->nullable();
            $table->string('phone')->nullable();
            $table->enum('role', ['participant', 'speaker', 'moderator'])->default('participant');
            $table->enum('attendance_status', ['registered', 'attended', 'absent'])->default('registered');
            $table->string('certificate_number')->nullable()->unique();
            $table->string('certificate_path')->nullable();
            $table->timestamp('certified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_registrations');
    }
};
