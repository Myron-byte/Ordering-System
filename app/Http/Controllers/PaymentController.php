<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Customer;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments
     */
    public function index()
    {
        $payments = Payment::with('customer')->paginate(15);
        return view('payments.index', compact('payments'));
    }

    /**
     * Show the form for creating a new payment
     */
    public function create()
    {
        $customers = Customer::all();
        return view('payments.create', compact('customers'));
    }

    /**
     * Store a newly created payment
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customerNumber' => 'required|integer|exists:customers,customerNumber',
            'checkNumber' => 'required|string|unique:payments',
            'paymentDate' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
        ]);

        Payment::create($validated);

        return redirect()->route('payments.index')->with('success', 'Payment created successfully!');
    }

    /**
     * Display a specific payment
     */
    public function show($customerNumber, $checkNumber)
    {
        $payment = Payment::findByCompositeKey($customerNumber, $checkNumber);
        return view('payments.show', compact('payment'));
    }

    /**
     * Show the form for editing a payment
     */
    public function edit($customerNumber, $checkNumber)
    {
        $payment = Payment::findByCompositeKey($customerNumber, $checkNumber);
        $customers = Customer::all();
        return view('payments.edit', compact('payment', 'customers'));
    }

    /**
     * Update a payment
     */
    public function update(Request $request, $customerNumber, $checkNumber)
    {
        $payment = Payment::findByCompositeKey($customerNumber, $checkNumber);

        $validated = $request->validate([
            'customerNumber' => 'required|integer|exists:customers,customerNumber',
            'checkNumber' => 'required|string|unique:payments,checkNumber,' . $checkNumber . ',checkNumber',
            'paymentDate' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $payment->update($validated);

        return redirect()->route('payments.index')->with('success', 'Payment updated successfully!');
    }

    /**
     * Delete a payment
     */
    public function destroy($customerNumber, $checkNumber)
    {
        $payment = Payment::findByCompositeKey($customerNumber, $checkNumber);
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Payment deleted successfully!');
    }
}
