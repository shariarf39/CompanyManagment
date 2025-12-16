<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Employee;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('employee')->orderBy('check_in', 'desc');
        if ($request->has('date') && $request->date) {
            $query->whereDate('check_in', $request->date);
        }
        $attendances = $query->get();
        return view('attendance.index', compact('attendances'));
    }

    public function checkIn(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);
        Attendance::create([
            'employee_id' => $request->employee_id,
            'check_in' => now(),
        ]);
        return redirect()->back();
    }

    public function checkOut(Request $request)
    {
        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
        ]);
        $attendance = Attendance::find($request->attendance_id);
        $attendance->check_out = now();
        $attendance->save();
        return redirect()->back();
    }
}
