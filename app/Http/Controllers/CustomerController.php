<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers
     */
    public function index()
    {
        $customers = Customer::paginate(15);
        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created customer
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customerName' => 'required|string|unique:customers',
            'contactLastName' => 'required|string',
            'contactFirstName' => 'required|string',
            'phone' => 'required|string',
            'addressLine1' => 'required|string',
            'addressLine2' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'nullable|string',
            'postalCode' => 'nullable|string',
            'country' => 'required|string',
            'creditLimit' => 'nullable|numeric',
        ]);

        // Get next customer number
        $lastCustomer = Customer::orderBy('customerNumber', 'desc')->first();
        $nextCustomerNumber = $lastCustomer ? $lastCustomer->customerNumber + 1 : 1;

        $validated['customerNumber'] = $nextCustomerNumber;

        Customer::create($validated);

        return redirect()->route('customers.index')->with('success', 'Customer created successfully!');
    }

    /**
     * Display a specific customer
     */
    public function show($id)
    {
        $customer = Customer::with('orders')->findOrFail($id);
        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing a customer
     */
    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update a customer
     */
    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'customerName' => 'required|string|unique:customers,customerName,' . $customer->customerNumber . ',customerNumber',
            'contactLastName' => 'required|string',
            'contactFirstName' => 'required|string',
            'phone' => 'required|string',
            'addressLine1' => 'required|string',
            'addressLine2' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'nullable|string',
            'postalCode' => 'nullable|string',
            'country' => 'required|string',
            'creditLimit' => 'nullable|numeric',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully!');
    }

    /**
     * Delete a customer
     */
    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        
        // Check if customer has orders
        if ($customer->orders()->count() > 0) {
            return redirect()->route('customers.index')->with('error', 'Cannot delete customer with existing orders!');
        }

        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully!');
    }
}
