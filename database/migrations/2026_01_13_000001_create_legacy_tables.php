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
        if (!Schema::hasTable('datadiri')) {
            Schema::create('datadiri', function (Blueprint $table) {
                $table->id('id_anggota');
                $table->string('name', 100)->nullable();
                $table->string('email', 100)->nullable();
                $table->string('username', 100)->nullable();
                $table->string('password', 255)->nullable();
                $table->string('tanggaldaftar', 100)->nullable();
                $table->string('tanggaldaftar1', 100)->nullable();
                $table->string('status', 100)->nullable();
                $table->string('level', 255)->nullable();
                $table->string('klaster', 255)->nullable();
                $table->string('md', 255)->nullable();
                $table->string('pejabat', 255)->nullable();
            });
        }

        if (!Schema::hasTable('data_i4')) {
            Schema::create('data_i4', function (Blueprint $table) {
                $table->id('id_data');
                $table->string('username', 100)->nullable();
                $table->string('ttl', 100)->nullable();
                $table->string('foto', 255)->nullable();
                $table->string('nama_depan', 255)->nullable();
                $table->string('gelar_depan', 255)->nullable();
                $table->string('gelar_belakang', 255)->nullable();
                $table->string('nomor_ktp', 255)->nullable();
                $table->string('jenis_kelamin', 255)->nullable();
                $table->string('agama', 255)->nullable();
                $table->string('kawasan', 255)->nullable();
                $table->string('negara_domisili', 100)->nullable();
                $table->text('alamat_indonesia')->nullable();
                $table->string('nomor_telepon', 100)->nullable();
                $table->string('pendidikan', 100)->nullable();
                $table->text('institusi')->nullable();
                $table->text('jurusan')->nullable();
                $table->text('asal_institusi')->nullable();
                $table->text('bidang_ilmu')->nullable();
                $table->text('bidang_kerja')->nullable();
                $table->text('google_scholar')->nullable();
                $table->string('pernyataan1', 100)->nullable();
                $table->string('pernyataan2', 100)->nullable();
                $table->string('pernyataan3', 100)->nullable();
                $table->string('pernyataan4', 100)->nullable();
                $table->string('aktivasi', 100)->nullable();
                $table->string('tgl_aktivasi', 255)->nullable();
                $table->string('reward_program', 255)->nullable();
                $table->string('nomeranggota', 255)->nullable();
                $table->string('status_keilmuwan', 255)->nullable();
                $table->string('diperbarui_pada', 255)->nullable();
                $table->string('hindex_google', 255)->nullable();
                $table->string('hindex_scopus', 255)->nullable();
                $table->text('kerjasama_mitra')->nullable();
                $table->text('reward_program_keterangan')->nullable();
                $table->date('repro_waktubayar')->nullable();
                $table->date('repro_waktuperpanjang')->nullable();
                $table->date('tanggalbayar')->nullable();
                $table->string('metodebayar', 255)->nullable();
                $table->string('nominalbayar', 255)->nullable();
                $table->string('buktibayar', 255)->nullable();
                $table->string('repro_confirmed', 100)->nullable();
                $table->string('i4prime_collaborator', 255)->nullable();
                $table->string('status_milist', 255)->nullable();
                $table->string('status_pending', 255)->nullable();
            });
        }

        if (!Schema::hasTable('i4prime')) {
            Schema::create('i4prime', function (Blueprint $table) {
                $table->id('id_submission');
                $table->string('username', 255)->nullable();
                $table->string('klaster_submit', 255)->nullable();
                $table->text('title')->nullable();
                $table->text('objective')->nullable();
                $table->text('methodology')->nullable();
                $table->text('findings')->nullable();
                
                $table->string('decision_1', 255)->nullable();
                $table->string('decision_2', 255)->nullable();
                $table->string('decision_3', 255)->nullable();
                $table->text('decision_4')->nullable();
                
                $table->text('catatan_1')->nullable();
                $table->text('catatan_2')->nullable();
                $table->text('catatan_3')->nullable();
                $table->text('catatan_4')->nullable();
                
                $table->text('collaborator_name')->nullable();
                
                $table->date('date_submit')->nullable();
                $table->date('date_reviewed_1')->nullable();
                $table->date('date_reviewed_2')->nullable();
                $table->date('date_reviewed_3')->nullable();
                $table->text('date_reviewed_4')->nullable();
                
                $table->date('date_decision_1')->nullable();
                $table->date('date_decision_2')->nullable();
                $table->date('date_decision_3')->nullable();
                $table->text('date_decision_4')->nullable();

                $table->string('file_path')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('i4prime');
        Schema::dropIfExists('data_i4');
        Schema::dropIfExists('datadiri');
    }
};
