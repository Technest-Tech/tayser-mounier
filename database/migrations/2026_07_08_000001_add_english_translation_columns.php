<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Additive English companion columns for all user-facing content.
 *
 * The existing columns keep the current (Arabic) content untouched; these
 * nullable `_en` siblings hold the optional English translation. No data is
 * removed or rewritten, so this is safe to run against production.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title');
            $table->text('description_en')->nullable()->after('description');
        });

        Schema::table('books', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title');
            $table->string('author_en')->nullable()->after('author');
            $table->text('description_en')->nullable()->after('description');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->string('name_en')->nullable()->after('name');
        });

        Schema::table('lessons', function (Blueprint $table) {
            $table->string('section_en')->nullable()->after('section');
            $table->string('title_en')->nullable()->after('title');
        });

        Schema::table('lesson_questions', function (Blueprint $table) {
            $table->string('question_en', 500)->nullable()->after('question');
        });

        Schema::table('lesson_question_options', function (Blueprint $table) {
            $table->string('text_en')->nullable()->after('text');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'description_en']);
        });

        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'author_en', 'description_en']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('name_en');
        });

        Schema::table('lessons', function (Blueprint $table) {
            $table->dropColumn(['section_en', 'title_en']);
        });

        Schema::table('lesson_questions', function (Blueprint $table) {
            $table->dropColumn('question_en');
        });

        Schema::table('lesson_question_options', function (Blueprint $table) {
            $table->dropColumn('text_en');
        });
    }
};
