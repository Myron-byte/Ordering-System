<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Office;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees
     */
    public function index()
    {
        $employees = Employee::with('office', 'manager')->paginate(15);
        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new employee
     */
    public function create()
    {
        $offices = Office::all();
        $managers = Employee::whereNotNull('employeeNumber')->get();
        return view('employees.create', compact('offices', 'managers'));
    }

    /**
     * Store a newly created employee
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employeeNumber' => 'required|integer|unique:employees',
            'lastName' => 'required|string',
            'firstName' => 'required|string',
            'extension' => 'required|string',
            'email' => 'required|email|unique:employees',
            'officeCode' => 'required|string|exists:offices,officeCode',
            'reportsTo' => 'nullable|integer|exists:employees,employeeNumber',
            'jobTitle' => 'required|string',
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully!');
    }

    /**
     * Display a specific employee
     */
    public function show($id)
    {
        $employee = Employee::with('office', 'manager', 'subordinates', 'customers')->findOrFail($id);
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing an employee
     */
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $offices = Office::all();
        $managers = Employee::where('employeeNumber', '!=', $employee->employeeNumber)->get();
        return view('employees.edit', compact('employee', 'offices', 'managers'));
    }

    /**
     * Update an employee
     */
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'employeeNumber' => 'required|integer|unique:employees,employeeNumber,' . $employee->employeeNumber . ',employeeNumber',
            'lastName' => 'required|string',
            'firstName' => 'required|string',
            'extension' => 'required|string',
            'email' => 'required|email|unique:employees,email,' . $employee->employeeNumber . ',employeeNumber',
            'officeCode' => 'required|string|exists:offices,officeCode',
            'reportsTo' => 'nullable|integer|exists:employees,employeeNumber',
            'jobTitle' => 'required|string',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully!');
    }

    /**
     * Delete an employee
     */
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        
        // Check if employee has subordinates
        if ($employee->subordinates()->count() > 0) {
            return redirect()->route('employees.index')->with('error', 'Cannot delete employee with subordinates!');
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully!');
    }
}
