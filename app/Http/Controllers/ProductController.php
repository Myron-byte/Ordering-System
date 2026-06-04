<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductLine;
use Illuminate\Http\Request;

class VehiclesController extends Controller
{
    /**
     * Display a listing of vehicles organized by category
     */
    public function index()
    {
        // Get all product lines (vehicle categories)
        $productLines = ProductLine::with('products')->get();
        
        // Get all vehicles for overview
        $allVehicles = Product::with('productLine')->get();
        
        return view('vehicles.index', compact('productLines', 'allVehicles'));
    }

    /**
     * Show the form for creating a new vehicle
     */
    public function create()
    {
        $productLines = ProductLine::all();
        return view('vehicles.create', compact('productLines'));
    }

    /**
     * Store a newly created vehicle
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'productCode' => 'required|string|unique:products',
            'productName' => 'required|string|max:100',
            'productLine' => 'required|string|exists:productlines,productLine',
            'modelYear' => 'required|integer|min:2000|max:2099',
            'make' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'trim' => 'required|string|max:50',
            'bodyType' => 'required|string|max:30',
            'color' => 'required|string|max:30',
            'engineType' => 'required|string|max:30',
            'engineDisplacement' => 'nullable|numeric|min:0.5|max:10',
            'transmission' => 'required|string|max:30',
            'fuelType' => 'required|string|max:20',
            'horsepower' => 'nullable|integer|min:50|max:1000',
            'productDescription' => 'required|string',
            'features' => 'nullable|string',
            'quantityInStock' => 'required|integer|min:0',
            'buyPrice' => 'required|numeric|min:0',
            'MSRP' => 'required|numeric|min:0',
        ]);

        Product::create($validated);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle added successfully!');
    }

    /**
     * Display a specific vehicle
     */
    public function show($id)
    {
        $vehicle = Product::where('productCode', $id)->with('productLine')->firstOrFail();
        return view('vehicles.show', compact('vehicle'));
    }

    /**
     * Show the form for editing a vehicle
     */
    public function edit($id)
    {
        $vehicle = Product::where('productCode', $id)->firstOrFail();
        $productLines = ProductLine::all();
        return view('vehicles.edit', compact('vehicle', 'productLines'));
    }

    /**
     * Update a vehicle
     */
    public function update(Request $request, $id)
    {
        $vehicle = Product::where('productCode', $id)->firstOrFail();

        $validated = $request->validate([
            'productName' => 'required|string|max:100',
            'productLine' => 'required|string|exists:productlines,productLine',
            'modelYear' => 'required|integer|min:2000|max:2099',
            'make' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'trim' => 'required|string|max:50',
            'bodyType' => 'required|string|max:30',
            'color' => 'required|string|max:30',
            'engineType' => 'required|string|max:30',
            'engineDisplacement' => 'nullable|numeric|min:0.5|max:10',
            'transmission' => 'required|string|max:30',
            'fuelType' => 'required|string|max:20',
            'horsepower' => 'nullable|integer|min:50|max:1000',
            'productDescription' => 'required|string',
            'features' => 'nullable|string',
            'quantityInStock' => 'required|integer|min:0',
            'buyPrice' => 'required|numeric|min:0',
            'MSRP' => 'required|numeric|min:0',
        ]);

        $vehicle->update($validated);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated successfully!');
    }

    /**
     * Delete a vehicle
     */
    public function destroy($id)
    {
        $vehicle = Product::where('productCode', $id)->firstOrFail();
        
        // Check if vehicle has related orders
        if ($vehicle->orderDetails()->count() > 0) {
            return redirect()->route('vehicles.index')->with('error', 'Cannot delete vehicle with existing orders!');
        }

        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted successfully!');
    }

    /**
     * Display vehicles by category/product line
     */
    public function byCategory($productLine)
    {
        $category = ProductLine::where('productLine', $productLine)->firstOrFail();
        $vehicles = $category->products()->get();
        
        return view('vehicles.category', compact('category', 'vehicles'));
    }

    /**
     * Search vehicles by specifications
     */
    public function search(Request $request)
    {
        $query = Product::query();

        if ($request->filled('make')) {
            $query->where('make', 'like', '%' . $request->make . '%');
        }

        if ($request->filled('model')) {
            $query->where('model', 'like', '%' . $request->model . '%');
        }

        if ($request->filled('fuelType')) {
            $query->where('fuelType', $request->fuelType);
        }

        if ($request->filled('minPrice')) {
            $query->where('MSRP', '>=', $request->minPrice);
        }

        if ($request->filled('maxPrice')) {
            $query->where('MSRP', '<=', $request->maxPrice);
        }

        $vehicles = $query->get();
        
        return view('vehicles.search', compact('vehicles'));
    }
}
