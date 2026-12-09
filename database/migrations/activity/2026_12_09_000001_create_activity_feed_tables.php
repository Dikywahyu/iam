<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('unit_kerja_id')->nullable()->index();
            $table->text('content');
            $table->json('hashtags')->nullable();
            $table->string('visibility', 20)->default('public')->index(); // public | unit | leadership
            $table->date('activity_date')->nullable()->index();
            $table->boolean('is_edited')->default(false);
            $table->timestamps();

            $table->foreign('unit_kerja_id')
                ->references('id')
                ->on('unit_kerjas')
                ->nullOnDelete();
        });

        Schema::create('activity_post_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('activity_posts')->cascadeOnDelete();
            $table->string('file_type', 20)->default('image'); // image | document
            $table->string('file_path');
            $table->string('original_name')->nullable();
            $table->string('mime_type', 120)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('activity_post_mentions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('activity_posts')->cascadeOnDelete();
            $table->foreignId('mentioned_user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['post_id', 'mentioned_user_id']);
        });

        Schema::create('activity_post_reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('activity_posts')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('reaction_type', 20); // clap | fire | bulb | like | love
            $table->timestamps();

            $table->unique(['post_id', 'user_id']);
        });

        Schema::create('activity_post_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('activity_posts')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('comment');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_post_comments');
        Schema::dropIfExists('activity_post_reactions');
        Schema::dropIfExists('activity_post_mentions');
        Schema::dropIfExists('activity_post_attachments');
        Schema::dropIfExists('activity_posts');
    }
};
