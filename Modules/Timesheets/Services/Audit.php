<?php

namespace Modules\Timesheets\Services;

use Illuminate\Support\Facades\DB;

class Audit
{
    public static function log(
        string $actor,
        string $action,
        int $id,
        ?string $before,
        string $after,
        ?string $reason = null
    ): void {
        DB::table('tsh_audits')->insert([
            'actor_ref' => $actor,
            'action' => $action,
            'subject_id' => $id,
            'before' => $before,
            'after' => $after,
            'reason' => $reason,
            'created_at' => now(),
        ]);
    }
}
