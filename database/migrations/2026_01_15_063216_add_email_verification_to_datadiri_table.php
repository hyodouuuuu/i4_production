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
        Schema::table('datadiri', function (Blueprint $table) {
            if (!Schema::hasColumn('datadiri', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('email');
            }
            if (!Schema::hasColumn('datadiri', 'activation_token')) {
                $table->string('activation_token', 64)->nullable()->after('email_verified_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('datadiri', function (Blueprint $table) {
            if (Schema::hasColumn('datadiri', 'email_verified_at')) {
                $table->dropColumn('email_verified_at');
            }
            if (Schema::hasColumn('datadiri', 'activation_token')) {
                $table->dropColumn('activation_token');
            }
        });
    }
};
