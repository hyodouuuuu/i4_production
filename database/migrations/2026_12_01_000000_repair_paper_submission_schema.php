<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paper_submissions', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->change();
        });

        if (! Schema::hasIndex('paper_submissions', 'paper_submissions_submission_code_unique')) {
            Schema::table('paper_submissions', function (Blueprint $table) {
                $table->unique('submission_code');
            });
        }

        if (! Schema::hasIndex('paper_submissions', 'paper_submissions_status_submitted_at_index')) {
            Schema::table('paper_submissions', function (Blueprint $table) {
                $table->index(['status', 'submitted_at']);
            });
        }

        if (! Schema::hasIndex('paper_submissions', 'paper_submissions_user_id_created_at_index')) {
            Schema::table('paper_submissions', function (Blueprint $table) {
                $table->index(['user_id', 'created_at']);
            });
        }
    }

    public function down(): void
    {
    }
};
