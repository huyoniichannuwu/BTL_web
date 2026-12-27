<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Dữ liệu GIẢ thay cho giờ đã duyệt, chờ MF-03. Bỏ bảng này khi tích hợp.
        Schema::create('tsh_demo_days', function (Blueprint $t) {
            $t->id();
            $t->string('employee_ref');
            $t->string('manager_ref');
            $t->date('work_date');
            $t->unsignedInteger('minutes');
            $t->string('invoice_ref')->nullable();
        });
        Schema::create('tsh_adjustments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('day_id')->constrained('tsh_demo_days');
            $t->integer('delta_minutes');
            $t->string('reason', 500);
            $t->string('status', 20); // pending | approved | rejected
            $t->string('invoicing_status', 20)->nullable(); // pending khi đã lập hóa đơn
            $t->string('pending_key')->nullable()->unique(); // chỉ 1 phiếu chờ cho mỗi dòng
            $t->string('decided_by')->nullable();
        });
        Schema::create('tsh_audits', function (Blueprint $t) {
            $t->id();
            $t->string('actor_ref');
            $t->string('action', 40);
            $t->unsignedBigInteger('subject_id');
            $t->string('before', 20)->nullable();
            $t->string('after', 20);
            $t->string('reason', 500)->nullable();
            $t->dateTime('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tsh_audits');
        Schema::dropIfExists('tsh_adjustments');
        Schema::dropIfExists('tsh_demo_days');
    }
};
