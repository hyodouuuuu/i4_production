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

        Schema::table('paper_files', function (Blueprint $table) {
            $table->unsignedBigInteger('uploaded_by')->nullable()->change();
        });

        Schema::table('paper_reviews', function (Blueprint $table) {
            $table->unsignedBigInteger('reviewer_id')->change();
        });

        Schema::table('paper_status_histories', function (Blueprint $table) {
            $table->unsignedBigInteger('changed_by')->nullable()->change();
        });

        Schema::table('publications', function (Blueprint $table) {
            $table->unsignedBigInteger('author_approval_by')->nullable()->change();
        });

        Schema::table('publication_consents', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->change();
        });

        Schema::table('paper_submissions', function (Blueprint $table) {
            $table->foreign('user_id')->references('id_anggota')->on('datadiri');
        });

        Schema::table('paper_files', function (Blueprint $table) {
            $table->foreign('uploaded_by')->references('id_anggota')->on('datadiri');
        });

        Schema::table('paper_reviews', function (Blueprint $table) {
            $table->foreign('reviewer_id')->references('id_anggota')->on('datadiri');
        });

        Schema::table('paper_status_histories', function (Blueprint $table) {
            $table->foreign('changed_by')->references('id_anggota')->on('datadiri');
        });

        Schema::table('publications', function (Blueprint $table) {
            $table->foreign('author_approval_by')->references('id_anggota')->on('datadiri');
        });

        Schema::table('publication_consents', function (Blueprint $table) {
            $table->foreign('owner_id')->references('id_anggota')->on('datadiri');
        });
    }

    public function down(): void
    {
        Schema::table('publication_consents', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
        });

        Schema::table('publications', function (Blueprint $table) {
            $table->dropForeign(['author_approval_by']);
        });

        Schema::table('paper_status_histories', function (Blueprint $table) {
            $table->dropForeign(['changed_by']);
        });

        Schema::table('paper_reviews', function (Blueprint $table) {
            $table->dropForeign(['reviewer_id']);
        });

        Schema::table('paper_files', function (Blueprint $table) {
            $table->dropForeign(['uploaded_by']);
        });

        Schema::table('paper_submissions', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
    }
};
