<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\AdminController;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// 一般ユーザー向けルーティング（認証必要）
Route::middleware('auth')->group(function () {
    Route::get('/attendance', [WorkerController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/clock-in', [WorkerController::class, 'clockIn'])->name('attendance.clock-in');
    Route::post('/attendance/clock-out', [WorkerController::class, 'clockOut'])->name('attendance.clock-out');
    Route::post('/attendance/rest-start', [WorkerController::class, 'restStart'])->name('attendance.rest-start');
    Route::post('/attendance/rest-end', [WorkerController::class, 'restEnd'])->name('attendance.rest-end');
    Route::get('/attendance/list', [WorkerController::class, 'list'])->name('attendance.list');
    Route::get('/attendance/detail/{id}', [WorkerController::class, 'detail'])->name('attendance.detail');
    Route::put('/attendance/detail/{id}', [WorkerController::class, 'update'])->name('attendance.update');
    Route::get('/stamp_correction_request/list', [WorkerController::class, 'requestIndex'])->name('request.index');
    Route::get('/stamp_correction_request/detail/{id}', [WorkerController::class, 'requestDetail'])->name('request.detail');
    Route::get('/verification/link', [WorkerController::class, 'showVerificationLink'])->name('verification.link');
    Route::post('/logout', function (Request $request) {
        $user = Auth::user();
        $isAdmin = $user && $user->role === 'admin';
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect($isAdmin ? route('admin') : '/login');
    })->name('logout');
});

// 管理者向けルーティング
Route::get('/admin', [AdminController::class, 'admin'])->name('admin');
Route::post('/admin/login', [AuthenticatedSessionController::class, 'store'])->name('admin.login');
Route::get('/admin/attendance/list', [AdminController::class, 'adminList'])->name('admin-list')->middleware('auth');
Route::get('/admin/attendance/{id}', [AdminController::class, 'adminDetail'])->name('admin-detail')->middleware('auth');
Route::put('/admin/attendance/{id}', [AdminController::class, 'adminDetailUpdate'])->name('admin-detail-update')->middleware('auth');
Route::get('/admin/staff/list', [AdminController::class, 'staffList'])->name('staff')->middleware('auth');
Route::get('/admin/attendance/staff/{id}', [AdminController::class, 'staffDetail'])->name('staff-detail')->middleware('auth');
Route::get('/admin/attendance/staff/{id}/export', [AdminController::class, 'staffDetailExport'])->name('staff-detail-export')->middleware('auth');
// PG12: 一般ユーザーと同じパスを使用。認証ミドルウェアで区別（コントローラー内で役割を確認）
Route::get('/stamp_correction_request/detail/{id}', [AdminController::class, 'adminFixesDetail'])->name('admin-fixes-detail')->middleware('auth');
Route::post('/stamp_correction_request/approve/{attendance_correct_request_id}', [AdminController::class, 'adminFixesApprove'])->name('admin-fixes-approve')->middleware('auth');