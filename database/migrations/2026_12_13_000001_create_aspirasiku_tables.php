<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->enum('role', ['user', 'admin'])->default('user');
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100)->unique();
            $t->text('description')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('complaints', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->string('ticket_number', 40)->unique();
            $t->enum('type', ['complaint', 'aspiration']);
            $t->string('title', 150);
            $t->text('description');
            $t->string('location')->nullable();
            $t->date('incident_date')->nullable();
            $t->enum('status', ['submitted', 'verified', 'processing', 'resolved', 'rejected', 'cancelled'])->default('submitted');
            $t->timestamp('resolved_at')->nullable();
            $t->timestamps();
            $t->index(['user_id', 'created_at']);
            $t->index(['status', 'created_at']);
            $t->index(['category_id', 'created_at']);
        });
        Schema::create('attachments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('complaint_id')->constrained()->restrictOnDelete();
            $t->string('original_name');
            $t->string('file_path');
            $t->string('mime_type', 100);
            $t->unsignedBigInteger('file_size');
            $t->timestamp('created_at')->useCurrent();
        });
        Schema::create('responses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('complaint_id')->constrained()->restrictOnDelete();
            $t->foreignId('admin_id')->constrained('users')->restrictOnDelete();
            $t->text('message');
            $t->timestamp('created_at')->useCurrent();
            $t->index(['complaint_id', 'created_at']);
        });
        Schema::create('status_histories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('complaint_id')->constrained()->restrictOnDelete();
            $t->foreignId('changed_by')->constrained('users')->restrictOnDelete();
            $t->string('previous_status', 30)->nullable();
            $t->string('new_status', 30);
            $t->text('notes')->nullable();
            $t->timestamp('created_at')->useCurrent();
            $t->index(['complaint_id', 'created_at']);
        });
    }

    public function down(): void
    {
        foreach (['status_histories', 'responses', 'attachments', 'complaints', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
