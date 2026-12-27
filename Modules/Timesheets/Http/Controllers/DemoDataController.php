<?php

namespace Modules\Timesheets\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * DỮ LIỆU GIẢ, chỉ chạy local. Xóa file này khi nối phần duyệt giờ (MF-03).
 */
class DemoDataController
{
    public function store(Request $request)
    {
        abort_unless(app()->environment('local', 'testing'), 404);

        $employee = (string) $request->user()->id;
        $manager = (string) User::where('email', 'sv.timesheets.02@erp.test')->value('id');
        abort_if($manager === '' || $manager === $employee, 422, 'Hãy đăng nhập tài khoản sv.timesheets.01.');

        if (DB::table('tsh_demo_days')->where('employee_ref', $employee)->doesntExist()) {
            // Một dòng chưa lập hóa đơn và một dòng đã lập.
            foreach ([null, 'INV-DEMO-001'] as $invoice) {
                DB::table('tsh_demo_days')->insert([
                    'employee_ref' => $employee,
                    'manager_ref' => $manager,
                    'work_date' => '2026-12-15',
                    'minutes' => 60,
                    'invoice_ref' => $invoice,
                ]);
            }
        }

        return response()->json(['ok' => true]);
    }
}
