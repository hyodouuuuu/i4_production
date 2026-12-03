<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id('id_event');
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('category', ['i4_talks', 'symposium', 'visiting_scholar', 'other'])->default('i4_talks');
            $table->string('banner_image')->nullable();
            $table->text('description')->nullable();
            $table->string('speaker_name')->nullable();
            $table->string('speaker_title')->nullable();
            $table->string('speaker_institution')->nullable();
            $table->string('speaker_avatar')->nullable();
            $table->date('event_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->enum('location_type', ['online', 'offline', 'hybrid'])->default('online');
            $table->text('location_link')->nullable();
            $table->integer('quota')->nullable();
            $table->string('certificate_template')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
