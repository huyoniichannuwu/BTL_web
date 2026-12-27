<?php

namespace Modules\Timesheets\Services;

use Illuminate\Support\Facades\DB;

/** TSH-MF-04. Không sửa dòng gốc; chỉ thêm phiếu chênh lệch. */
class AdjustmentService
{
    public function request(string $user, int $dayId, int $delta, string $reason): object
    {
        return DB::transaction(function () use ($user, $dayId, $delta, $reason) {
            $day = DB::table('tsh_demo_days')
                ->where('id', $dayId)
                ->where('employee_ref', $user)
                ->lockForUpdate()
                ->first();
            abort_unless($day, 404);
            $old = DB::table('tsh_adjustments')->where('pending_key', (string) $dayId)->first();
            if ($old) {
                abort_unless(
                    $old->delta_minutes == $delta && $old->reason === $reason,
                    409,
                    'Dòng này đang có phiếu chờ duyệt.'
                );

                return $old;
            }
            abort_if($this->total($day) + $delta < 0, 422, 'Giờ sau điều chỉnh không được âm.');
            $id = DB::table('tsh_adjustments')->insertGetId([
                'day_id' => $dayId,
                'delta_minutes' => $delta,
                'reason' => $reason,
                'status' => 'pending',
                'pending_key' => (string) $dayId,
            ]);
            Audit::log($user, 'adjustment.request', $id, null, 'pending', $reason);

            return DB::table('tsh_adjustments')->find($id);
        });
    }

    public function decide(string $user, int $id, string $decision): object
    {
        return DB::transaction(function () use ($user, $id, $decision) {
            $adj = DB::table('tsh_adjustments')->where('id', $id)->lockForUpdate()->first();
            abort_unless($adj, 404);
            $day = DB::table('tsh_demo_days')->find($adj->day_id);
            abort_unless(
                $day->manager_ref === $user && $day->employee_ref !== $user,
                403,
                'Bạn không có quyền duyệt phiếu này.'
            );
            if ($adj->status !== 'pending') {
                abort_unless($adj->status === $decision, 409, 'Phiếu đã được quyết định.');

                return $adj;
            }
            DB::table('tsh_adjustments')
                ->where('id', $id)
                ->update([
                    'status' => $decision,
                    'pending_key' => null,
                    'decided_by' => $user,
                    // Chưa nối Invoicing: giữ pending, không coi là đã xử lý.
                    'invoicing_status' => $decision === 'approved' && $day->invoice_ref ? 'pending' : null,
                ]);
            Audit::log($user, 'adjustment.decide', $id, 'pending', $decision, $adj->reason);

            return DB::table('tsh_adjustments')->find($id);
        });
    }

    public function total(object $day): int
    {
        return $day->minutes +
            (int) DB::table('tsh_adjustments')
                ->where('day_id', $day->id)
                ->where('status', 'approved')
                ->sum('delta_minutes');
    }
}
