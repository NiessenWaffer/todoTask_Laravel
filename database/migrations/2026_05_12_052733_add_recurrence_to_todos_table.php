<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            $table->boolean('is_recurring')->default(false)->after('completed_at');
            $table->string('recurrence_pattern')->nullable()->after('is_recurring');
        });
    }

    public function down(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            $table->dropColumn(['is_recurring', 'recurrence_pattern']);
        });
    }
};
