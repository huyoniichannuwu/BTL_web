<?php

namespace Modules\Timesheets\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Timesheets\Services\TimerService;

class TimerController
{
    public function __construct(private TimerService $timers)
    {
    }

    public function index(Request $request)
    {
        $rows = DB::table('tsh_timers')
            ->where('employee_ref', $this->user($request))
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        return view('timesheets::timer', ['timers' => $rows]);
    }

    public function start(Request $request)
    {
        $data = $request->validate(['task_ref' => ['required', 'string', 'max:100']]);

        return response()->json($this->timers->start($this->user($request), $data['task_ref']), 201);
    }

    public function stop(Request $request, int $timer)
    {
        return response()->json($this->timers->stop($this->user($request), $timer));
    }

    public function confirm(Request $request, int $timer)
    {
        return response()->json($this->timers->confirm($this->user($request), $timer));
    }

    private function user(Request $request): string
    {
        return (string) $request->user()->id;
    }
}
