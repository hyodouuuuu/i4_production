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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('to_username'); // Username penerima (member yang dihubungi)
            $table->string('from_name'); // Nama pengirim
            $table->string('from_email'); // Email pengirim
            $table->string('subject'); // Judul korespondensi
            $table->text('message'); // Isi korespondensi
            $table->boolean('is_read')->default(false); // Status sudah dibaca atau belum
            $table->timestamp('read_at')->nullable(); // Waktu dibaca
            $table->timestamps();
            
            // Index for faster queries
            $table->index('to_username');
            $table->index('is_read');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
