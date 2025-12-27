<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;

/*
|--------------------------------------------------------------------------
| API Routes - Student ID: 2251172476
|--------------------------------------------------------------------------
*/

// --- PHẦN 2: AUTHENTICATION (CÔNG KHAI) ---
Route::prefix('auth')->group(function () {
    Route::post('/register/patient', [AuthController::class, 'registerPatient']); // 2.1
    Route::post('/register/doctor', [AuthController::class, 'registerDoctor']);   // 2.2
    Route::post('/login', [AuthController::class, 'login']);                      // 2.3
});

// --- PHẦN 4: DOCTOR MANAGEMENT (CÔNG KHAI) ---
Route::get('/doctors', [DoctorController::class, 'index']); // 4.1 Danh sách bác sĩ
Route::get('/doctors/{id}', [DoctorController::class, 'show']); // 4.2 Chi tiết bác sĩ
Route::get('/doctors/{id}/schedules', [DoctorController::class, 'indexSchedule']); // 4.4 Xem lịch làm việc

// --- CÁC ROUTE YÊU CẦU ĐĂNG NHẬP (MIDDLEWARE) ---
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth cá nhân
    Route::post('/auth/logout', [AuthController::class, 'logout']); // 2.4
    Route::get('/auth/me', [AuthController::class, 'me']);           // 3.4

    // --- PHẦN 3: PATIENT MANAGEMENT ---
    Route::get('/patients', [PatientController::class, 'index']);      // 3.1 Lấy tất cả (Admin)
    Route::get('/patients/{id}', [PatientController::class, 'show']); // 3.2 Chi tiết
    Route::put('/patients/{id}', [PatientController::class, 'update']); // 3.3 Cập nhật hồ sơ

    // --- PHẦN 4: DOCTOR MANAGEMENT (DÀNH CHO BÁC SĨ) ---
    Route::put('/doctors/{id}', [DoctorController::class, 'update']); // 4.3 Cập nhật thông tin bác sĩ
    Route::post('/doctors/{id}/schedules', [DoctorController::class, 'storeSchedule']); // 4.4 Tạo lịch làm việc
    Route::put('/doctors/{id}/schedules/{schedule_id}', [DoctorController::class, 'updateSchedule']); // 4.4 Sửa lịch
    Route::delete('/doctors/{id}/schedules/{schedule_id}', [DoctorController::class, 'deleteSchedule']); // 4.4 Xóa lịch

    // --- PHẦN 5: APPOINTMENT MANAGEMENT ---
    Route::post('/appointments', [AppointmentController::class, 'store']); // 5.1 Đặt lịch hẹn
    Route::get('/appointments/{id}', [AppointmentController::class, 'show']); // 5.2 Chi tiết lịch hẹn
    Route::get('/patients/{id}/appointments', [AppointmentController::class, 'patientAppointments']); // 5.3 Lịch của bệnh nhân
    Route::get('/doctors/{id}/appointments', [AppointmentController::class, 'doctorAppointments']); // 5.4 Lịch của bác sĩ
    Route::put('/appointments/{id}/confirm', [AppointmentController::class, 'confirm']); // 5.6 Xác nhận lịch
    Route::put('/appointments/{id}/complete', [AppointmentController::class, 'complete']); // 5.7 Hoàn thành khám
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy']); // 5.8 Hủy lịch hẹn
});