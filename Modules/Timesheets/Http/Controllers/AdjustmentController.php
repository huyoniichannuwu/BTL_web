<?php

namespace Modules\Timesheets\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Timesheets\Services\AdjustmentService;

class AdjustmentController
{
    public function __construct(private AdjustmentService $service)
    {
    }

    public function index(Request $request)
    {
        $me = (string) $request->user()->id;
        $days = DB::table('tsh_demo_days')
            ->where('employee_ref', $me)
            ->orWhere('manager_ref', $me)
            ->orderBy('id')
            ->get();
        foreach ($days as $day) {
            $day->total = $this->service->total($day);
            $day->adjustments = DB::table('tsh_adjustments')
                ->where('day_id', $day->id)
                ->orderBy('id')
                ->get();
        }

        return view('timesheets::adjustments', ['days' => $days, 'me' => $me]);
    }

    public function store(Request $request, int $day)
    {
        $data = $request->validate([
            'delta_minutes' => ['required', 'integer', 'not_in:0', 'between:-1440,1440'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        return response()->json(
            $this->service->request(
                (string) $request->user()->id,
                $day,
                (int) $data['delta_minutes'],
                $data['reason']
            ),
            201
        );
    }

    public function decide(Request $request, int $adjustment)
    {
        $data = $request->validate(['decision' => ['required', 'in:approved,rejected']]);

        return response()->json(
            $this->service->decide((string) $request->user()->id, $adjustment, $data['decision'])
        );
    }
}
