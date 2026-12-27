<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tsh_timers', function (Blueprint $t) {
            $t->id();
            $t->string('employee_ref');
            $t->string('task_ref'); // pending: chưa nối module Project
            $t->dateTime('started_at');
            $t->dateTime('stopped_at')->nullable();
            $t->string('status', 20); // running | stopped | confirmed
            // Bằng employee_ref khi đang chạy, NULL khi dừng: CSDL chặn 2 timer cùng lúc.
            $t->string('running_key')->nullable()->unique();
        });
        Schema::create('tsh_entries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('timer_id')->nullable()->unique()->constrained('tsh_timers');
            $t->string('employee_ref');
            $t->string('source', 20);
            $t->string('timezone', 64);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tsh_entries');
        Schema::dropIfExists('tsh_timers');
    }
};
