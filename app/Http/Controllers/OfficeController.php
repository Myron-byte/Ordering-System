<?php

namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\Http\Request;

class OfficeController extends Controller
{
    /**
     * Display a listing of offices
     */
    public function index()
    {
        $offices = Office::paginate(15);
        return view('offices.index', compact('offices'));
    }

    /**
     * Show the form for creating a new office
     */
    public function create()
    {
        return view('offices.create');
    }

    /**
     * Store a newly created office
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'officeCode' => 'required|string|unique:offices',
            'city' => 'required|string',
            'phone' => 'required|string',
            'addressLine1' => 'required|string',
            'addressLine2' => 'nullable|string',
            'state' => 'nullable|string',
            'country' => 'required|string',
            'postalCode' => 'nullable|string',
            'territory' => 'required|string',
        ]);

        Office::create($validated);

        return redirect()->route('offices.index')->with('success', 'Office created successfully!');
    }

    /**
     * Display a specific office
     */
    public function show($id)
    {
        $office = Office::with('employees')->findOrFail($id);
        return view('offices.show', compact('office'));
    }

    /**
     * Show the form for editing an office
     */
    public function edit($id)
    {
        $office = Office::findOrFail($id);
        return view('offices.edit', compact('office'));
    }

    /**
     * Update an office
     */
    public function update(Request $request, $id)
    {
        $office = Office::findOrFail($id);

        $validated = $request->validate([
            'officeCode' => 'required|string|unique:offices,officeCode,' . $office->officeCode . ',officeCode',
            'city' => 'required|string',
            'phone' => 'required|string',
            'addressLine1' => 'required|string',
            'addressLine2' => 'nullable|string',
            'state' => 'nullable|string',
            'country' => 'required|string',
            'postalCode' => 'nullable|string',
            'territory' => 'required|string',
        ]);

        $office->update($validated);

        return redirect()->route('offices.index')->with('success', 'Office updated successfully!');
    }

    /**
     * Delete an office
     */
    public function destroy($id)
    {
        $office = Office::findOrFail($id);
        
        // Check if office has employees
        if ($office->employees()->count() > 0) {
            return redirect()->route('offices.index')->with('error', 'Cannot delete office with existing employees!');
        }

        $office->delete();

        return redirect()->route('offices.index')->with('success', 'Office deleted successfully!');
    }
}
