<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationApprovalController;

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

Route::get('/roles', [RoleController::class, 'index']);
Route::post('/roles', [RoleController::class, 'store']);

Route::get('/patients', function () {
    return view('patients');
});
Route::get('/registration-approval', [RegistrationApprovalController::class, 'index']);
Route::post('/registration-approval', [RegistrationApprovalController::class, 'update']);

Route::get('/patient-of-doctor', function () {
    return view('patient-of-doctor');
});
Route::get('/doctor-home', function () {
    return view('doctor-home');
});
Route::get('/payment', function () {
    return view('payment');
});
Route::get('/additional-info', function () {
    return view('additional-patient-info');
});
Route::get('/patient-home', function () {
    return view('patients-home');
});
Route::get('/caregiver-home', function () {
    return view('caregivers-home');
});
Route::get('/family-home', function () {
    return view('family-home');
});
Route::get('/appointments', function () {
    return view('doctor-appointment');
});
Route::get('/employees', function () {
    return view('employee');
});
Route::get('/roster', function () {
    return view('roster');
});
Route::get('/roster/new', function () {
    return view('new-roster');
});
Route::get('/admin-report', function () {
    return view('admin-report');
});