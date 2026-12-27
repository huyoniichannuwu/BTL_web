<?php

namespace Modules\Timesheets\Services;

use Illuminate\Support\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/** TSH-MF-02. Lưu mốc gốc của máy chủ, chưa làm tròn. */
class TimerService
{
    public function start(string $user, string $task): object
    {
        try {
            $id = DB::table('tsh_timers')->insertGetId([
                'employee_ref' => $user,
                'task_ref' => $task,
                'started_at' => now(),
                'status' => 'running',
                'running_key' => $user,
            ]);
        } catch (UniqueConstraintViolationException) {
            abort(409, 'Bạn đang có một timer chạy. Hãy dừng nó trước.');
        }

        Audit::log($user, 'timer.start', $id, null, 'running');

        return DB::table('tsh_timers')->find($id);
    }

    public function stop(string $user, int $id): object
    {
        return DB::transaction(function () use ($user, $id) {
            $timer = $this->owned($user, $id);
            // Dừng lặp: trả kết quả cũ, không đổi mốc dừng.
            if ($timer->status === 'running') {
                DB::table('tsh_timers')
                    ->where('id', $id)
                    ->update([
                        'stopped_at' => now(),
                        'status' => 'stopped',
                        'running_key' => null,
                    ]);
                Audit::log($user, 'timer.stop', $id, 'running', 'stopped');
            }

            // Đã xác nhận thì trả kèm dòng giờ đã tạo (MF-02: bấm dừng lặp).
            $result = DB::table('tsh_timers')->find($id);
            $result->entry = DB::table('tsh_entries')->where('timer_id', $id)->first();

            return $result;
        });
    }

    public function confirm(string $user, int $id): object
    {
        return DB::transaction(function () use ($user, $id) {
            $timer = $this->owned($user, $id);
            abort_if($timer->status === 'running', 409, 'Hãy dừng timer trước khi xác nhận.');
            abort_if(
                self::parts($timer->started_at, $timer->stopped_at) === [],
                422,
                'Thời lượng phải lớn hơn 0.'
            );
            $entry = DB::table('tsh_entries')->where('timer_id', $id)->first();
            if ($entry) {
                return $entry;
            }
            $entryId = DB::table('tsh_entries')->insertGetId([
                'timer_id' => $id,
                'employee_ref' => $user,
                'source' => 'timer',
                'timezone' => 'Asia/Ho_Chi_Minh',
            ]);
            DB::table('tsh_timers')
                ->where('id', $id)
                ->update(['status' => 'confirmed']);
            Audit::log($user, 'timer.confirm', $id, 'stopped', 'confirmed');

            return DB::table('tsh_entries')->find($entryId);
        });
    }

    /** Chia theo ngày giờ Việt Nam. Giữ số giây gốc, chưa làm tròn (nhóm trưởng chưa chốt). */
    public static function parts(string $start, string $stop): array
    {
        $to = Carbon::parse($stop);
        $parts = [];
        for ($at = Carbon::parse($start); $at < $to; $at = $end) {
            $end = $at->copy()->addDay()->startOfDay()->min($to);
            $parts[] = [
                'date' => $at->toDateString(),
                'seconds' => $end->getTimestamp() - $at->getTimestamp(),
            ];
        }

        return $parts;
    }

    private function owned(string $user, int $id): object
    {
        $timer = DB::table('tsh_timers')
            ->where('employee_ref', $user)
            ->where('id', $id)
            ->lockForUpdate()
            ->first();
        abort_unless($timer, 404);

        return $timer;
    }
}
