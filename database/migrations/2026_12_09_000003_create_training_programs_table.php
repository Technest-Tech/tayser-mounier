<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "احجز دورتك": courses that institutions, centres and associations can book
 * for on-site/online delivery. Separate from the video courses sold on the
 * site — many of these are never published as recorded courses.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->string('image')->nullable();
            $table->json('topics')->nullable();
            $table->string('duration')->nullable();
            $table->string('audience')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('course_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_program_id')->nullable()->constrained()->nullOnDelete();
            // Snapshot of the requested course's title, kept if it is later deleted.
            $table->string('program_title')->nullable();
            $table->string('organization');
            $table->string('contact_name');
            $table->string('phone', 40);
            $table->string('email')->nullable();
            $table->unsignedInteger('attendees')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('new');
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_requests');
        Schema::dropIfExists('training_programs');
    }
};
