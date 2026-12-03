<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('paper_submissions', 'language')) {
            Schema::table('paper_submissions', function (Blueprint $table) {
                $table->string('language', 16)->nullable()->after('research_category');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('paper_submissions', 'language')) {
            Schema::table('paper_submissions', function (Blueprint $table) {
                $table->dropColumn('language');
            });
        }
    }
};
