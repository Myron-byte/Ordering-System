<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use App\Models\OrderDetail;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of orders
     */
    public function index()
    {
        $orders = Order::with(['customer', 'orderDetails.product'])->paginate(15);
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new order
     */
    public function create()
    {
        // Auto-generate next order number with 0001 format
        $lastOrder = Order::orderBy('orderNumber', 'desc')->first();
        $nextOrderNumber = $lastOrder ? $lastOrder->orderNumber + 1 : 1;
        $formattedOrderNumber = str_pad($nextOrderNumber, 4, '0', STR_PAD_LEFT);
        
        // Get today's date for auto-population
        $todayDate = now()->format('Y-m-d');
        
        // Get all available vehicles/products grouped by productLine
        $vehicles = Product::with('productLine')->orderBy('productLine')->orderBy('productName')->get();
        $vehiclesByType = $vehicles->groupBy('productLine');
        
        return view('orders.create', compact('formattedOrderNumber', 'todayDate', 'vehiclesByType', 'vehicles'));
    }

    /**
     * Store a newly created order
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'orderNumber' => 'required|unique:orders',
            'customerName' => 'required|string',
            'orderDate' => 'required|date',
            'requiredDate' => 'required|date',
            'shippedDate' => 'nullable|date',
            'status' => 'required|in:Pending,Processing,Completed,Cancelled,Shipped',
            'comments' => 'nullable|string',
            'vehicles' => 'required|array',
            'vehicles.*' => 'required|string|exists:products,productCode',
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1',
        ]);

        // Validate stock availability BEFORE creating order
        $stockErrors = [];
        foreach ($validated['vehicles'] as $index => $productCode) {
            $product = Product::find($productCode);
            $quantity = $validated['quantities'][$index] ?? 1;
            
            if ($product && $quantity > $product->quantityInStock) {
                $stockErrors[] = "{$product->productName}: Only {$product->quantityInStock} in stock (trying to order {$quantity})";
            }
        }

        if (!empty($stockErrors)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Insufficient stock: ' . implode('; ', $stockErrors));
        }

        // Try to find customer by name (case-insensitive)
        $customer = Customer::whereRaw('LOWER("customerName") = ?', [strtolower($validated['customerName'])])
            ->first();
        
        // If customer not found, create a new one
        if (!$customer) {
            // Get the next customer number
            $lastCustomer = Customer::orderBy('customerNumber', 'desc')->first();
            $nextCustomerNumber = $lastCustomer ? $lastCustomer->customerNumber + 1 : 1;
            
            $customer = Customer::create([
                'customerNumber' => $nextCustomerNumber,
                'customerName' => $validated['customerName'],
                'contactLastName' => 'Not Registered',
                'contactFirstName' => ' ',
                'phone' => 'Not Registered',
                'addressLine1' => 'Not Registered',
                'city' => 'Not Registered',
                'country' => 'Not Registered',
            ]);
        }

        // Prepare data for database
        $orderData = [
            'orderNumber' => $validated['orderNumber'],
            'orderDate' => $validated['orderDate'],
            'requiredDate' => $validated['requiredDate'],
            'shippedDate' => $validated['shippedDate'],
            'status' => $validated['status'],
            'comments' => $validated['comments'],
            'customerNumber' => $customer->customerNumber,
        ];

        $order = Order::create($orderData);

        // Add order details for each selected vehicle
        foreach ($validated['vehicles'] as $index => $productCode) {
            $product = Product::find($productCode);
            if ($product) {
                $quantity = $validated['quantities'][$index] ?? 1;
                
                OrderDetail::create([
                    'orderNumber' => $order->orderNumber,
                    'productCode' => $productCode,
                    'quantityOrdered' => $quantity,
                    'priceEach' => $product->MSRP,
                    'orderLineNumber' => $index + 1,
                ]);

                // Decrease stock for this product
                $product->decrement('quantityInStock', $quantity);
            }
        }

        return redirect()->route('orders.index')->with('success', 'Order created successfully!');
    }

    /**
     * Display a specific order
     */
    public function show($id)
    {
        $order = Order::with(['customer', 'orderDetails.product'])->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing an order
     */
    public function edit($id)
    {
        $order = Order::findOrFail($id);
        
        // Get all available vehicles/products grouped by productLine
        $vehicles = Product::with('productLine')->orderBy('productLine')->orderBy('productName')->get();
        $vehiclesByType = $vehicles->groupBy('productLine');
        
        // Get currently selected vehicles for this order
        $selectedVehicles = $order->orderDetails->pluck('productCode')->toArray();
        
        return view('orders.edit', compact('order', 'vehiclesByType', 'vehicles', 'selectedVehicles'));
    }

    /**
     * Update an order
     */
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $validated = $request->validate([
            'customerName' => 'required|string',
            'orderDate' => 'required|date',
            'requiredDate' => 'required|date',
            'shippedDate' => 'nullable|date',
            'status' => 'required|in:Pending,Processing,Completed,Cancelled,Shipped',
            'comments' => 'nullable|string',
            'vehicles' => 'required|array',
            'vehicles.*' => 'required|string|exists:products,productCode',
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1',
        ]);

        // Validate stock availability BEFORE updating order
        // Account for quantities already in this order (will be restored)
        $stockErrors = [];
        
        // Get map of current quantities in order
        $currentOrderQuantities = [];
        foreach ($order->orderDetails as $detail) {
            $currentOrderQuantities[$detail->productCode] = $detail->quantityOrdered;
        }
        
        foreach ($validated['vehicles'] as $index => $productCode) {
            $product = Product::find($productCode);
            $quantity = $validated['quantities'][$index] ?? 1;
            
            if ($product) {
                // Calculate available stock considering what will be restored
                $currentQty = $currentOrderQuantities[$productCode] ?? 0;
                $availableStock = $product->quantityInStock + $currentQty;
                
                if ($quantity > $availableStock) {
                    $stockErrors[] = "{$product->productName}: Only {$availableStock} available (with current order restoration)";
                }
            }
        }

        if (!empty($stockErrors)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Insufficient stock: ' . implode('; ', $stockErrors));
        }

        // Try to find customer by name (case-insensitive)
        $customer = Customer::whereRaw('LOWER("customerName") = ?', [strtolower($validated['customerName'])])
            ->first();
        
        // If customer not found, create a new one
        if (!$customer) {
            // Get the next customer number
            $lastCustomer = Customer::orderBy('customerNumber', 'desc')->first();
            $nextCustomerNumber = $lastCustomer ? $lastCustomer->customerNumber + 1 : 1;
            
            $customer = Customer::create([
                'customerNumber' => $nextCustomerNumber,
                'customerName' => $validated['customerName'],
                'contactLastName' => 'Not Registered',
                'contactFirstName' => ' ',
                'phone' => 'Not Registered',
                'addressLine1' => 'Not Registered',
                'city' => 'Not Registered',
                'country' => 'Not Registered',
            ]);
        }

        // Prepare data for update
        $updateData = [
            'orderDate' => $validated['orderDate'],
            'requiredDate' => $validated['requiredDate'],
            'shippedDate' => $validated['shippedDate'],
            'status' => $validated['status'],
            'comments' => $validated['comments'],
            'customerNumber' => $customer->customerNumber,
        ];

        $order->update($updateData);

        // Restore stock for old order details before deleting
        foreach ($order->orderDetails as $oldDetail) {
            $oldProduct = Product::find($oldDetail->productCode);
            if ($oldProduct) {
                $oldProduct->increment('quantityInStock', $oldDetail->quantityOrdered);
            }
        }

        // Remove old order details
        $order->orderDetails()->delete();

        // Add new order details for each selected vehicle
        foreach ($validated['vehicles'] as $index => $productCode) {
            $product = Product::find($productCode);
            if ($product) {
                $quantity = $validated['quantities'][$index] ?? 1;
                
                OrderDetail::create([
                    'orderNumber' => $order->orderNumber,
                    'productCode' => $productCode,
                    'quantityOrdered' => $quantity,
                    'priceEach' => $product->MSRP,
                    'orderLineNumber' => $index + 1,
                ]);

                // Decrease stock for this product
                $product->decrement('quantityInStock', $quantity);
            }
        }

        return redirect()->route('orders.index')->with('success', 'Order updated successfully!');
    }

    /**
     * Delete an order
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        
        // Restore stock for all items in this order
        foreach ($order->orderDetails as $detail) {
            $product = Product::find($detail->productCode);
            if ($product) {
                $product->increment('quantityInStock', $detail->quantityOrdered);
            }
        }
        
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully!');
    }
}
