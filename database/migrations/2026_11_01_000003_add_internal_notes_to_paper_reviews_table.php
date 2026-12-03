<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('paper_reviews', 'internal_notes')) {
            Schema::table('paper_reviews', function (Blueprint $table) {
                $table->text('internal_notes')->nullable()->after('general_comments');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('paper_reviews', 'internal_notes')) {
            Schema::table('paper_reviews', function (Blueprint $table) {
                $table->dropColumn('internal_notes');
            });
        }
    }
};
