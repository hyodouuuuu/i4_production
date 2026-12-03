<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paper_submissions', function (Blueprint $table) {
            $table->unsignedInteger('metadata_version')->default(1);
        });

        Schema::create('publication_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paper_submission_id')->constrained('paper_submissions');
            $table->foreignId('publication_id')->constrained('publications');
            $table->integer('owner_id');
            $table->enum('decision', ['approved', 'rejected']);
            $table->char('metadata_hash', 64);
            $table->json('metadata_snapshot');
            $table->timestamp('responded_at');
            $table->timestamps();

            $table->unique(
                ['paper_submission_id', 'metadata_hash'],
                'publication_consent_submission_version_unique',
            );
            $table->index(['paper_submission_id', 'responded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publication_consents');
        Schema::table('paper_submissions', function (Blueprint $table) {
            $table->dropColumn('metadata_version');
        });
    }
};
