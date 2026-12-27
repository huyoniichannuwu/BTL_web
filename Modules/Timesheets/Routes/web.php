<?php

use App\Training\Routes as ExampleRoutes;
use Illuminate\Support\Facades\Route;
use Modules\Timesheets\Http\Controllers\AdjustmentController;
use Modules\Timesheets\Http\Controllers\DemoDataController;
use Modules\Timesheets\Http\Controllers\TimerController;

// Đây là điểm vào thực hành, không tuyên bố module nghiệp vụ đã hoàn thành.
// Scanner lõi đã bọc web + module.active:Timesheets; vẫn phải thêm auth/can ở đây.
Route::redirect('/modules/timesheets', '/modules/timesheets/examples')
    ->middleware(['auth', 'can:access Timesheets'])
    ->name('modules.timesheets.index');

ExampleRoutes::register('Timesheets', 'timesheets');

Route::middleware(['auth', 'can:access Timesheets'])
    ->prefix('modules/timesheets')
    ->name('modules.timesheets.')
    ->group(function () {
        // TSH-MF-02: bộ đếm giờ (TV2).
        Route::controller(TimerController::class)
            ->prefix('timers')
            ->name('timers.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'start')->name('start');
                Route::post('/{timer}/stop', 'stop')->whereNumber('timer')->name('stop');
                Route::post('/{timer}/confirm', 'confirm')->whereNumber('timer')->name('confirm');
            });

        // TSH-MF-04: điều chỉnh giờ (TV2). Giờ đã duyệt đang là dữ liệu giả.
        Route::controller(AdjustmentController::class)
            ->prefix('adjustments')
            ->name('adjustments.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/days/{day}', 'store')->whereNumber('day')->name('store');
                Route::post('/{adjustment}/decision', 'decide')->whereNumber('adjustment')->name('decide');
            });

        // Xóa dòng này khi nối phần duyệt giờ (MF-03).
        Route::post('adjustments/demo', [DemoDataController::class, 'store'])->name('adjustments.demo');
    });
