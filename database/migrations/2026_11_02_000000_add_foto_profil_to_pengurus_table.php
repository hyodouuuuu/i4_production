<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengurus', function (Blueprint $table) {
            $table->string('foto_profil')->nullable()->after('ttd_image');
        });

        $photos = [
            'Hendro Wicaksono' => 'hendro.png',
            'Irwan Liapto Simanullang' => 'irwan.png',
            'Januar Widakdo' => 'januar.png',
            'Noor Rohmah Mayasari' => 'rohmah.png',
            'Walvenardo' => 'walvenardo.png',
            'Debbie Natalia Suwardi' => 'debbie.png',
            'Jekson Robertlee' => 'jekson.png',
            'Dian Arum Sinta' => 'dian.png',
            'Wayan Dadang' => 'wayan.png',
            'Rachmad Andri Atmoko' => 'rachmad.png',
            'Diana Hapsari' => 'diana.png',
            'Alif Gita Arumsari' => 'alif-gita.png',
            'Nindy Sabrina' => 'nindy.png',
            'Eko Heru Prasetyo' => 'eko.png',
            'Galih Ramadana Suwito' => 'galih.png',
            'Riskina Juwita' => 'riskina.png',
            'Tri Nisa Widyastuti' => 'tri-nisa.png',
            'Adrian Nengkoda' => 'adrian.png',
            'Lydia Helena Wong' => 'lydia.png',
            'Taufiq Asyhari' => 'taufiq.png',
            'Tahta Amrillah' => 'tahta.png',
            'Iqbal Mochtar' => 'iqbal.png',
            'Fatwa Firdaus Abdi' => 'fatwa.png',
            'Rezzy Eko Caraka' => 'rezzy.png',
            'Elmo Juanara' => 'elmo.png',
            'Muhammad Aziz' => 'aziz.png',
            'Davin' => 'davin.png',
            'Indah Ria Lestari' => 'indah.png',
        ];

        foreach ($photos as $name => $filename) {
            DB::table('pengurus')
                ->where('nama', 'like', '%' . $name . '%')
                ->update(['foto_profil' => 'images/pengurus/' . $filename]);
        }
    }

    public function down(): void
    {
        Schema::table('pengurus', function (Blueprint $table) {
            $table->dropColumn('foto_profil');
        });
    }
};
