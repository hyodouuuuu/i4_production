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
        Schema::create('broadcast_messages', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul/template broadcast
            $table->string('subject'); // Subject pesan
            $table->text('message'); // Isi pesan
            $table->string('from_name')->default('Admin I4 Indonesia'); // Nama pengirim
            $table->string('from_email'); // Email pengirim
            $table->string('send_type')->default('all'); // all, single, selected, kawasan, negara, klaster
            $table->json('recipient_filters')->nullable(); // Filter untuk recipient (kawasan, negara, klaster, selected users)
            $table->json('recipient_usernames')->nullable(); // Username yang dipilih (untuk single/selected)
            $table->integer('total_recipients')->default(0); // Jumlah penerima
            $table->integer('total_sent')->default(0); // Jumlah yang berhasil dikirim
            $table->string('status')->default('draft'); // draft, sent, sending
            $table->foreignId('created_by')->nullable(); // ID admin yang membuat
            $table->timestamp('sent_at')->nullable(); // Waktu dikirim
            $table->timestamps();
            
            // Index
            $table->index('status');
            $table->index('send_type');
            $table->index('created_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('broadcast_messages');
    }
};
