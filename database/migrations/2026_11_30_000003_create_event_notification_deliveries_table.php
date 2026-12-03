<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_notification_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events', 'id_event')->cascadeOnDelete();
            $table->foreignId('event_registration_id')
                ->nullable()
                ->constrained('event_registrations', 'id_registration')
                ->cascadeOnDelete();
            $table->unsignedBigInteger('recipient_user_id')->nullable();
            $table->string('recipient_email')->nullable();
            $table->string('status', 32)->default('pending');
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->text('error')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->unique(['event_id', 'event_registration_id'], 'event_notification_registration_unique');
            $table->unique(['event_id', 'recipient_user_id'], 'event_notification_user_unique');
            $table->index(['event_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_notification_deliveries');
    }
};
