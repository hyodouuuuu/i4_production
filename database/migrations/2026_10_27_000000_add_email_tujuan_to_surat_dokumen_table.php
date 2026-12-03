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
        Schema::table('surat_dokumen', function (Blueprint $table) {
            if (!Schema::hasColumn('surat_dokumen', 'email_tujuan')) {
                $table->text('email_tujuan')->nullable()->after('tujuan');
            }
            if (!Schema::hasColumn('surat_dokumen', 'sent_at')) {
                $table->timestamp('sent_at')->nullable()->after('created_by');
            }
            if (!Schema::hasColumn('surat_dokumen', 'last_send_status')) {
                $table->string('last_send_status')->nullable()->after('sent_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_dokumen', function (Blueprint $table) {
            if (Schema::hasColumn('surat_dokumen', 'last_send_status')) {
                $table->dropColumn('last_send_status');
            }
            if (Schema::hasColumn('surat_dokumen', 'sent_at')) {
                $table->dropColumn('sent_at');
            }
            if (Schema::hasColumn('surat_dokumen', 'email_tujuan')) {
                $table->dropColumn('email_tujuan');
            }
        });
    }
};
