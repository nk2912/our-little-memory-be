<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('address')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamps();
        });

        Schema::create('routines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('place_id')->nullable()->constrained('places')->nullOnDelete();
            $table->string('title');
            $table->string('repeat_type');
            $table->string('day_of_week')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('color')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('routine_occurrences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('routine_id')->constrained('routines')->cascadeOnDelete();
            $table->date('occurrence_date');
            $table->string('status')->default('pending');
            $table->text('note')->nullable();
            $table->timestamps();
            $table->unique(['routine_id', 'occurrence_date']);
        });

        Schema::create('memories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('place_id')->nullable()->constrained('places')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('memory_date');
            $table->string('mood')->nullable();
            $table->boolean('is_favorite')->default(false);
            $table->timestamps();
        });

        Schema::create('memory_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('memory_id')->constrained('memories')->cascadeOnDelete();
            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->boolean('is_cover')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('color')->nullable();
            $table->timestamps();
        });

        Schema::create('memory_tags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('memory_id')->constrained('memories')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['memory_id', 'tag_id']);
        });

        Schema::create('special_dates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('special_date');
            $table->string('type');
            $table->unsignedInteger('remind_before_days')->default(0);
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('special_date_id')->nullable()->constrained('special_dates')->cascadeOnDelete();
            $table->string('type');
            $table->string('channel');
            $table->boolean('sent')->default(false);
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('memory_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('memory_id')->constrained('memories')->cascadeOnDelete();
            $table->foreignId('shared_with')->constrained('users')->cascadeOnDelete();
            $table->timestamp('created_at')->nullable();
            $table->unique(['memory_id', 'shared_with']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memory_shares');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('special_dates');
        Schema::dropIfExists('memory_tags');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('memory_images');
        Schema::dropIfExists('memories');
        Schema::dropIfExists('routine_occurrences');
        Schema::dropIfExists('routines');
        Schema::dropIfExists('places');
    }
};
