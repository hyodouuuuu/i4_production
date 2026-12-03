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
        if (!Schema::hasTable('surat_dokumen')) {
            Schema::create('surat_dokumen', function (Blueprint $table) {
                $table->id();
                $table->string('kode_verifikasi', 64)->unique();
                $table->string('nomor_surat')->index();
                $table->string('perihal');
                $table->string('tujuan')->nullable();
                $table->date('tanggal_surat');
                $table->string('penandatangan')->nullable();
                $table->string('jabatan_penandatangan')->nullable();
                $table->text('keterangan')->nullable();
                $table->string('posisi_qr', 32)->default('bottom-right'); // bottom-right, bottom-left, top-right, top-left
                $table->integer('halaman_qr')->default(1); // 1 = first, -1 = last page, or page number
                $table->integer('margin_x')->default(15);
                $table->integer('margin_y')->default(15);
                $table->integer('qr_size')->default(28);
                $table->string('file_asli');
                $table->string('file_signed')->nullable();
                $table->string('created_by')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_dokumen');
    }
};
