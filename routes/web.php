
<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\AuthController;



Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

use App\Http\Controllers\DashboardController;

Route::middleware('auth')->group(function () {
	Route::get('/dashboard', [DashboardController::class, 'index']);
	Route::get('/allview', function() {
		if (!auth()->user()->is_admin) abort(403);
		$employees = \App\Models\Employee::all();
		$attendances = \App\Models\Attendance::with('employee')->get();
		$invoices = \App\Models\Invoice::all();
		return view('allview', compact('employees', 'attendances', 'invoices'));
	});

	Route::get('/', [EmployeeController::class, 'index']);
	Route::get('/employees', [EmployeeController::class, 'index']);
	Route::post('/employees', [EmployeeController::class, 'store']);
	Route::post('/employees/{id}/update', [EmployeeController::class, 'update']);
	Route::post('/employees/{id}/delete', [EmployeeController::class, 'destroy']);

	Route::get('/attendance', [AttendanceController::class, 'index']);
	Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn']);
	Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut']);

	Route::get('/invoices', [InvoiceController::class, 'index']);
	Route::post('/invoices', [InvoiceController::class, 'store']);
	Route::post('/invoices/{id}/update', [InvoiceController::class, 'update']);
	Route::post('/invoices/{id}/delete', [InvoiceController::class, 'destroy']);
	Route::get('/invoices/{id}/print', [InvoiceController::class, 'print']);
});
