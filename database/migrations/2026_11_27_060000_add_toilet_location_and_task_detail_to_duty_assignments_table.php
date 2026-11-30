<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('duty_assignments', function (Blueprint $table) {
            $table->string('toilet_location')->nullable()->after('canteen_id');
            $table->string('task_detail')->nullable()->after('toilet_location');
        });
    }

    public function down(): void
    {
        Schema::table('duty_assignments', function (Blueprint $table) {
            $table->dropColumn(['toilet_location', 'task_detail']);
        });
    }
};
