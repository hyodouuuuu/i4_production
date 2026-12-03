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
        // 4. Riwayat Pendidikan (Education)
        if (!Schema::hasTable('riwayat_pendidikan')) {
            Schema::create('riwayat_pendidikan', function (Blueprint $table) {
                $table->id('id_riwayat');
                $table->string('id_user', 255)->nullable();
                $table->string('jenjang_pendidikan', 255)->nullable();
                $table->string('jurusan', 255)->nullable();
                $table->string('nama_sekolah', 255)->nullable();
                $table->string('kota', 255)->nullable();
                $table->string('negara', 255)->nullable();
                $table->string('tahun_mulai', 255)->nullable();
                $table->string('tahun_selesai', 255)->nullable();
                $table->string('status_lulus', 255)->nullable();
            });
        }

        // 5. Riwayat Pekerjaan (Employment)
        if (!Schema::hasTable('riwayat_pekerjaan')) {
            Schema::create('riwayat_pekerjaan', function (Blueprint $table) {
                $table->id('id_riwayat');
                $table->string('id_user', 255)->nullable();
                $table->string('nama_perusahaan', 255)->nullable();
                $table->string('jabatan', 255)->nullable();
                $table->string('kota', 255)->nullable();
                $table->string('negara', 255)->nullable();
                $table->string('tahun_mulai', 255)->nullable();
                $table->string('tahun_selesai', 255)->nullable();
                $table->text('deskripsi')->nullable();
            });
        }

        // 6. Riwayat Organisasi (Organization)
        if (!Schema::hasTable('riwayat_organisasi')) {
            Schema::create('riwayat_organisasi', function (Blueprint $table) {
                $table->id('id_riwayat');
                $table->string('id_user', 255)->nullable();
                $table->string('nama_organisasi', 255)->nullable();
                $table->string('jabatan', 255)->nullable();
                $table->string('kota', 255)->nullable();
                $table->string('negara', 255)->nullable();
                $table->string('tahun_mulai', 255)->nullable();
                $table->string('tahun_selesai', 255)->nullable();
            });
        }

        // 7. Riwayat Penelitian (Research)
        if (!Schema::hasTable('riwayat_penelitian')) {
            Schema::create('riwayat_penelitian', function (Blueprint $table) {
                $table->id('id_penelitian');
                $table->string('id_user', 255)->nullable();
                $table->string('judul_jurnal', 255)->nullable();
                $table->string('tahun_terbit', 255)->nullable();
                $table->string('penerbit', 255)->nullable();
                $table->text('link_jurnal')->nullable();
            });
        }

        // 8. Keuangan (Finance)
        if (!Schema::hasTable('keuangan')) {
            Schema::create('keuangan', function (Blueprint $table) {
                $table->id('id');
                $table->string('user_id', 255)->nullable();
                $table->string('date_pembayaran', 255)->nullable();
                $table->string('metode_bayar', 255)->nullable();
                $table->integer('nominal_bayar')->nullable();
                $table->string('bukti_bayar', 255)->nullable();
                $table->text('keterangan')->nullable();
                $table->string('status_approve', 255)->nullable();
            });
        }

        // 9. I4Prime Status
        if (!Schema::hasTable('i4prime_status')) {
            Schema::create('i4prime_status', function (Blueprint $table) {
                $table->id('id_stat');
                $table->string('nama_klaster', 255)->nullable();
                $table->string('status', 255)->nullable();
                $table->text('email_klaster')->nullable();
            });
        }
        
        // 10. Menu Mobile & Message (Optional but in dump, good to have)
        if (!Schema::hasTable('menu_mobile')) {
            Schema::create('menu_mobile', function (Blueprint $table) {
                $table->id('id_menu');
                $table->string('nama_menu', 255)->nullable();
                $table->string('icon', 255)->nullable();
                $table->string('link', 255)->nullable();
                $table->string('status', 100)->nullable();
            });
        }

        if (!Schema::hasTable('message')) {
            Schema::create('message', function (Blueprint $table) {
                $table->id('id_message');
                $table->string('id_user', 255)->nullable(); // sender
                    $table->string('id_penerima', 255)->nullable(); // receiver
                $table->text('message')->nullable();
                $table->string('status', 100)->nullable();
                $table->dateTime('created_at')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('message');
        Schema::dropIfExists('menu_mobile');
        Schema::dropIfExists('i4prime_status');
        Schema::dropIfExists('keuangan');
        Schema::dropIfExists('riwayat_penelitian');
        Schema::dropIfExists('riwayat_organisasi');
        Schema::dropIfExists('riwayat_pekerjaan');
        Schema::dropIfExists('riwayat_pendidikan');
    }
};
