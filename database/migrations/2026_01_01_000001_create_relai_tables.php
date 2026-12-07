<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 160)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('initials', 4);
            $table->string('preferred_lang', 2)->default('id');
            $table->string('preferred_theme', 10)->default('light');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('leader_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('ab', 4);
            $table->text('description')->nullable();
            $table->string('school', 120)->nullable();
            $table->string('academic_year', 30)->nullable();
            $table->string('color', 16)->default('#3E0F8D');
            $table->string('code', 16)->unique();
            $table->boolean('approval_required')->default(false);
            $table->timestamps();
        });

        Schema::create('class_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 20)->default('anggota');
            $table->timestamp('joined_at')->useCurrent();
            $table->unique(['classroom_id', 'user_id']);
        });

        Schema::create('pending_invites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->string('email', 160);
            $table->string('role', 40)->default('Anggota');
            $table->timestamp('sent_at')->useCurrent();
            $table->unique(['classroom_id', 'email']);
        });

        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->string('category', 20)->default('tugas'); // tugas | kelompok
            $table->string('ket', 255);
            $table->string('mapel', 100);
            $table->string('guru', 100)->nullable();
            $table->string('jenis', 10)->default('luring'); // luring | daring
            $table->date('deadline_date')->nullable();
            $table->time('deadline_time')->nullable();
            $table->string('group_name', 120)->nullable();
            $table->timestamps();
        });

        // Centang selesai pribadi per user_id
        Schema::create('task_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->timestamp('completed_at')->useCurrent();
            $table->unique(['user_id', 'task_id']);
        });

        Schema::create('group_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->string('member_name', 120);
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->string('type', 20)->default('text');
            $table->text('body');
            $table->string('event_title', 160)->nullable();
            $table->string('event_when', 120)->nullable();
            $table->string('event_place', 120)->nullable();
            $table->string('event_month', 12)->nullable();
            $table->string('event_day', 4)->nullable();
            $table->string('image_label', 120)->nullable();
            $table->timestamps();
        });

        Schema::create('poll_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->string('label', 140);
            $table->integer('votes_count')->default(0);
        });

        Schema::create('poll_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('poll_option_id')->constrained()->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['user_id', 'post_id']);
        });

        Schema::create('check_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->string('label', 140);
            $table->boolean('is_checked')->default(false);
        });

        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->string('attachable_type', 20); // task | post
            $table->unsignedBigInteger('attachable_id');
            $table->string('name', 255);
            $table->string('kind', 10)->default('file');
            $table->string('size_label', 32);
            $table->string('file_path', 500);
            $table->timestamp('created_at')->useCurrent();
            $table->index(['attachable_type', 'attachable_id']);
        });

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->smallInteger('hari'); // 0 = Senin .. 6 = Minggu
            $table->string('mapel', 100);
            $table->string('guru', 100);
            $table->string('mulai', 10);
            $table->string('selesai', 10);
            $table->string('ruang', 60)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('push_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('endpoint')->unique();
            $table->text('public_key')->nullable();
            $table->text('auth_token')->nullable();
            $table->string('content_encoding', 32)->default('aes128gcm');
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('push_subscriptions');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('check_items');
        Schema::dropIfExists('poll_votes');
        Schema::dropIfExists('poll_options');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('group_members');
        Schema::dropIfExists('task_completions');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('pending_invites');
        Schema::dropIfExists('class_members');
        Schema::dropIfExists('classrooms');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};
