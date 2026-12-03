<?php

use App\Enums\PaperSubmissionStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $statuses = array_map(
            static fn (PaperSubmissionStatus $status): string => $status->value,
            PaperSubmissionStatus::cases(),
        );

        if (! Schema::hasTable('paper_submissions')) {
            Schema::create('paper_submissions', function (Blueprint $table) use ($statuses) {
                $table->id();
                $table->string('submission_code')->unique();
                $table->integer('user_id');
                $table->string('title');
                $table->longText('abstract')->nullable();
                $table->json('keywords')->nullable();
                $table->string('research_category')->nullable();
                $table->enum('status', $statuses)->default(PaperSubmissionStatus::Submitted->value);
                $table->timestamp('submitted_at')->nullable();
                $table->timestamp('accepted_at')->nullable();
                $table->timestamp('rejected_at')->nullable();
                $table->timestamp('published_at')->nullable();
                $table->timestamps();

                $table->index(['status', 'submitted_at']);
                $table->index(['user_id', 'created_at']);
            });
        }

        Schema::create('paper_authors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paper_submission_id')->constrained('paper_submissions');
            $table->string('author_name');
            $table->string('affiliation')->nullable();
            $table->string('email')->nullable();
            $table->unsignedSmallInteger('author_order');
            $table->boolean('is_corresponding_author')->default(false);
            $table->timestamps();

            $table->unique(['paper_submission_id', 'author_order']);
        });

        Schema::create('paper_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paper_submission_id')->constrained('paper_submissions');
            $table->unsignedInteger('version_number');
            $table->string('file_path', 512)->unique();
            $table->string('original_filename');
            $table->string('mime_type', 127)->nullable();
            $table->unsignedBigInteger('file_size');
            $table->integer('uploaded_by')->nullable();
            $table->text('revision_notes')->nullable();
            $table->boolean('is_final')->default(false);
            $table->timestamps();

            $table->unique(['paper_submission_id', 'version_number']);
            $table->index(['paper_submission_id', 'is_final']);
        });

        Schema::create('paper_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paper_submission_id')->constrained('paper_submissions');
            $table->integer('reviewer_id');
            $table->unsignedSmallInteger('review_round');
            $table->enum('originality_score', [1, 2, 3, 4, 5]);
            $table->enum('relevance_score', [1, 2, 3, 4, 5]);
            $table->enum('methodology_score', [1, 2, 3, 4, 5]);
            $table->enum('writing_quality_score', [1, 2, 3, 4, 5]);
            $table->enum('results_conclusions_score', [1, 2, 3, 4, 5]);
            $table->text('general_comments')->nullable();
            $table->string('decision', 32)->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['paper_submission_id', 'reviewer_id', 'review_round'],
                'paper_review_round_reviewer_unique',
            );
            $table->index(['paper_submission_id', 'review_round']);
        });

        Schema::create('paper_status_histories', function (Blueprint $table) use ($statuses) {
            $table->id();
            $table->foreignId('paper_submission_id')->constrained('paper_submissions');
            $table->enum('old_status', $statuses)->nullable();
            $table->enum('new_status', $statuses);
            $table->integer('changed_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['paper_submission_id', 'created_at']);
        });

        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paper_submission_id')->unique()->constrained('paper_submissions');
            $table->string('publication_title')->nullable();
            $table->string('doi')->nullable()->unique();
            $table->text('citation')->nullable();
            $table->string('license')->nullable();
            $table->date('publication_date')->nullable();
            $table->string('publisher')->nullable();
            $table->string('volume')->nullable();
            $table->string('issue')->nullable();
            $table->string('page_range')->nullable();
            $table->json('publication_metadata')->nullable();
            $table->timestamp('author_approval_at')->nullable();
            $table->integer('author_approval_by')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
        Schema::dropIfExists('paper_status_histories');
        Schema::dropIfExists('paper_reviews');
        Schema::dropIfExists('paper_files');
        Schema::dropIfExists('paper_authors');
        Schema::dropIfExists('paper_submissions');
    }
};
