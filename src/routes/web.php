<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Middleware\EnsureParticipantLoggedIn;
use App\Http\Controllers\StaffCheckinController;
use App\Http\Middleware\EnsureStaffLoggedIn;


// Route::get('/', function () {
//     return view('welcome');
// })->name('welcome');

// หน้าลงทะเบียนเข้าร่วมงาน
// Route::get('/register', function () {
//     return view('event.register');
// })->name('event.register');

// หน้า ticket
//Route::get('/ticket/{ticket_code?}', [EventRegistrationController::class, 'ticket'])->name('event.ticket');

// หน้าแรก (Landing Page)
Route::get('/', [EventRegistrationController::class, 'landing'])->name('event.welcome');

// กลุ่มหน้าที่เปิดให้เข้าได้ทั่วไป (ไม่ต้อง Login)
Route::get('/register', [EventRegistrationController::class, 'create'])->name('event.register');
Route::post('/register', [EventRegistrationController::class, 'store'])->name('event.register.store');

// ระบบ Login / Logout สำหรับผู้เข้าร่วมงาน
Route::get('/login-event', [EventRegistrationController::class, 'showLoginForm'])->name('event.login');
Route::post('/login-event', [EventRegistrationController::class, 'login'])->name('event.login.submit');
Route::post('/logout-event', [EventRegistrationController::class, 'logout'])->name('event.logout');

// กลุ่มหน้าที่ "ต้อง Login ก่อน" ถึงจะเข้าใช้งานได้
Route::middleware([EnsureParticipantLoggedIn::class])->group(function () {
    Route::get('/ticket', [EventRegistrationController::class, 'ticket'])->name('event.ticket');
});

// ระบบ Login / Logout ฝั่ง Staff
Route::get('/staff-login', [StaffCheckinController::class, 'showLoginForm'])->name('staff.login');
Route::post('/staff-login', [StaffCheckinController::class, 'login'])->name('staff.login.submit');
Route::post('/staff-logout', [StaffCheckinController::class, 'logout'])->name('staff.logout');

// กลุ่มหน้าที่ต้อง Login เป็น Staff/Admin ก่อนถึงจะเข้าได้
Route::middleware([EnsureStaffLoggedIn::class])->group(function () {
    Route::get('/staff-checkin', [StaffCheckinController::class, 'index'])->name('event.checkin');
    Route::post('/staff-checkin/scan', [StaffCheckinController::class, 'scan'])->name('event.checkin.scan');
    Route::get('/admin-dashboard', [StaffCheckinController::class, 'dashboard'])->name('event.dashboard');
    Route::get('/find-ticket', [EventRegistrationController::class, 'search'])->name('event.search');
});


