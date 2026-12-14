<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Homepage announcements ("الواجهة الرئيسية"): admin-managed cards shown in the
 * hero — e.g. "نزل حديثاً: كتاب كذا" with an image, an uploaded video or a
 * YouTube link. Several active items rotate as a slider.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('badge')->nullable();
            $table->string('title')->nullable();
            $table->text('body')->nullable();
            $table->string('media_type')->default('image');
            $table->string('image')->nullable();
            $table->string('video')->nullable();
            $table->string('youtube_id')->nullable();
            $table->string('button_text')->nullable();
            $table->string('button_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
