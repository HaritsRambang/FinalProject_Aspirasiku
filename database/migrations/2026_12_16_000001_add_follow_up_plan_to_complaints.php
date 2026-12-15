<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->string('follow_up_assignee', 120)->nullable();
            $table->text('follow_up_action')->nullable();
            $table->date('follow_up_due_on')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn(['follow_up_assignee', 'follow_up_action', 'follow_up_due_on']);
        });
    }
};
