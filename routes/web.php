<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationApprovalController;
use App\Http\Controllers\AdditionalInfoController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\CaregiverHomeController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\FamilyHomeController;
use App\Http\Controllers\PatientHomeController;
use App\Http\Controllers\RosterController;
use App\Http\Middleware\RoleAccess;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorHomeController;
use App\Http\Controllers\PatientOfDoctorController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('home');
});
Route::get('/login', function () {
    return view('login');
});
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/roles', [RoleController::class, 'index'])
    ->middleware(RoleAccess::class . ':admin');
Route::post('/roles', [RoleController::class, 'store'])
    ->middleware(RoleAccess::class . ':admin');

Route::get('/patients', [PatientController::class, 'index'])
    ->middleware(RoleAccess::class . ':admin,supervisor,doctor,caregiver');

Route::get('/registration-approval', [RegistrationApprovalController::class, 'index'])
    ->middleware(RoleAccess::class . ':admin,supervisor');
Route::post('/registration-approval', [RegistrationApprovalController::class, 'update'])
    ->middleware(RoleAccess::class . ':admin,supervisor');

Route::get('/patient-of-doctor', [PatientOfDoctorController::class, 'show'])
    ->middleware(RoleAccess::class . ':doctor');
Route::post('/patient-of-doctor', [PatientOfDoctorController::class, 'store'])
    ->middleware(RoleAccess::class . ':doctor');

Route::get('/doctor-home', [DoctorHomeController::class, 'index'])
    ->middleware(RoleAccess::class . ':doctor');

Route::get('/payment', [PaymentController::class, 'show'])
    ->middleware(RoleAccess::class . ':admin');
Route::post('/payment', [PaymentController::class, 'store'])
    ->middleware(RoleAccess::class . ':admin');

Route::get('/additional-info', [AdditionalInfoController::class, 'index'])
    ->middleware(RoleAccess::class . ':admin,supervisor');
Route::post('/additional-info', [AdditionalInfoController::class, 'store'])
    ->middleware(RoleAccess::class . ':admin,supervisor');

Route::get('/patient-home', [PatientHomeController::class, 'show'])
    ->middleware(RoleAccess::class . ':patient');
Route::post('/patient-home', [PatientHomeController::class, 'update'])
    ->middleware(RoleAccess::class . ':patient');

Route::get('/caregiver-home', [CaregiverHomeController::class, 'show'])
    ->middleware(RoleAccess::class . ':caregiver');
Route::post('/caregiver-home', [CaregiverHomeController::class, 'update'])
    ->middleware(RoleAccess::class . ':caregiver');

Route::get('/family-home', [FamilyHomeController::class, 'show'])
    ->middleware(RoleAccess::class . ':family');

Route::get('/appointments', [AppointmentController::class, 'index'])
    ->middleware(RoleAccess::class . ':admin,supervisor');
Route::post('/appointments', [AppointmentController::class, 'store'])
    ->middleware(RoleAccess::class . ':admin,supervisor');

Route::get('/employees', [EmployeeController::class, 'index'])
    ->middleware(RoleAccess::class . ':admin,supervisor');
Route::post('/employees', [EmployeeController::class, 'updateSalary'])
    ->middleware(RoleAccess::class . ':admin');

Route::get('/roster', [RosterController::class, 'index']);
Route::get('/roster/new', [RosterController::class, 'create'])
    ->middleware(RoleAccess::class . ':admin,supervisor');
Route::post('/roster/new', [RosterController::class, 'store'])
    ->middleware(RoleAccess::class . ':admin,supervisor');

Route::get('/admin-report', [AdminReportController::class, 'index'])
    ->middleware(RoleAccess::class . ':admin,supervisor');