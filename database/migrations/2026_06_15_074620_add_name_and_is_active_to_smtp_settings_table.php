<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('smtp_settings', function (Blueprint $table) {
            $table->string('name')->default('Default SMTP')->after('id');
            $table->boolean('is_active')->default(false)->after('mail_from_name');
        });

        DB::table('smtp_settings')->where('id', DB::table('smtp_settings')->min('id'))->update(['is_active' => true]);
    }

    public function down(): void
    {
        Schema::table('smtp_settings', function (Blueprint $table) {
            $table->dropColumn(['name', 'is_active']);
        });
    }
};
