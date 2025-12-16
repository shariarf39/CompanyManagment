<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        Employee::create(['name' => $request->name]);
        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $employee->update(['name' => $request->name]);
        return redirect()->back();
    }

    public function destroy($id)
    {
        Employee::findOrFail($id)->delete();
        return redirect()->back();
    }
}
