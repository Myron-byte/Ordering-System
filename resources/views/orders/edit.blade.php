<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order - Classic Model Cars</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: 260px;
            background-color: #1a1f2e;
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
        }

        .sidebar-brand {
            padding: 24px 20px;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-nav {
            padding: 16px 0;
            flex: 1;
        }

        .sidebar-nav a {
            display: block;
            padding: 12px 20px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 15px;
            transition: all 0.2s;
        }

        .sidebar-nav a:hover {
            color: white;
            background-color: rgba(255,255,255,0.06);
        }

        .sidebar-nav a.active {
            color: white;
            background-color: rgba(255,255,255,0.12);
            font-weight: 500;
        }

        /* ── Main Content ── */
        .main {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: white;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e8eaed;
        }

        .topbar span {
            font-size: 14px;
            color: #555;
        }

        .content {
            padding: 32px;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-header h1 {
            font-size: 24px;
            font-weight: 700;
            color: #1a1f2e;
        }

        .page-header p {
            font-size: 14px;
            color: #888;
            margin-top: 4px;
        }

        /* ── Form ── */
        .form-container {
            background: white;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            max-width: 600px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #1a1f2e;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 32px;
        }

        .btn {
            padding: 10px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: opacity 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover { opacity: 0.88; }

        .btn-dark {
            background-color: #1a1f2e;
            color: white;
        }

        .btn-outline {
            background: white;
            border: 1px solid #ddd;
            color: #333;
        }

        .error {
            color: #c62828;
            font-size: 12px;
            margin-top: 4px;
        }

        /* ── Vehicles Section ── */
        .vehicles-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 24px;
        }

        .vehicles-section h3 {
            font-size: 15px;
            font-weight: 600;
            color: #333;
            margin-bottom: 16px;
        }

        .vehicle-type-group {
            margin-bottom: 20px;
        }

        .vehicle-type-label {
            font-size: 13px;
            font-weight: 600;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            display: block;
        }

        .vehicle-items {
            display: grid;
            gap: 12px;
        }

        .vehicle-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #e0e0e0;
        }

        .vehicle-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            flex-shrink: 0;
        }

        .vehicle-info {
            flex: 1;
            min-width: 0;
        }

        .vehicle-name {
            font-size: 14px;
            font-weight: 500;
            color: #333;
        }

        .vehicle-details {
            font-size: 12px;
            color: #888;
            margin-top: 2px;
        }

        .quantity-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .quantity-group label {
            font-size: 12px;
            color: #666;
            margin: 0;
        }

        .quantity-group input {
            width: 60px;
            padding: 6px 8px;
            font-size: 13px;
        }

        .selected-vehicles {
            background: #e8f5e9;
            border: 1px solid #c8e6c9;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 24px;
            display: none;
        }

        .selected-vehicles.show {
            display: block;
        }

        .selected-vehicles h4 {
            font-size: 13px;
            font-weight: 600;
            color: #2e7d32;
            margin-bottom: 8px;
        }

        .selected-vehicle-item {
            font-size: 13px;
            color: #2e7d32;
            padding: 4px 0;
        }

        .content {
            overflow-y: auto;
            max-height: calc(100vh - 80px);
        }

        /* ── Stock Warnings ── */
        .stock-warnings {
            display: none;
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 13px;
            line-height: 1.5;
        }

        .stock-warnings.show {
            display: block;
        }

        .stock-warning-item {
            margin: 4px 0;
        }

        .stock-ok {
            font-size: 11px;
            color: #2e7d32;
            display: inline-block;
            margin-top: 2px;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">Classic Model Cars</div>
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('orders.index') }}" class="active">Orders</a>
            <a href="{{ route('vehicles.index') }}">Vehicles</a>
            <a href="{{ route('customers.index') }}">Customers</a>
        </nav>
    </aside>

    <!-- Main -->
    <div class="main">

        <!-- Top Bar -->
        <div class="topbar">
            <span>Update order information</span>
            <span>Admin</span>
        </div>

        <!-- Content -->
        <div class="content">

            <div class="page-header">
                <h1>Edit Order</h1>
                <p>Update customer order details</p>
            </div>

            <!-- Form -->
            <div class="form-container">
                <form action="{{ route('orders.update', $order->orderNumber) }}" method="POST" id="orderForm">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="orderNumber">Order Number</label>
                        <input type="text" id="orderNumber" name="orderNumber" value="{{ $order->orderNumber }}" readonly style="background-color: #f5f5f5; cursor: not-allowed;">
                    </div>

                    <div class="form-group">
                        <label for="customerName">Customer Name</label>
                        <input type="text" id="customerName" name="customerName" value="{{ $order->customer->customerName ?? '' }}" required>
                        @error('customerName')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="orderDate">Order Date</label>
                        <input type="date" id="orderDate" name="orderDate" value="{{ $order->orderDate->format('Y-m-d') }}" required>
                        @error('orderDate')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="requiredDate">Required Date</label>
                        <input type="date" id="requiredDate" name="requiredDate" value="{{ $order->requiredDate->format('Y-m-d') }}" required>
                        @error('requiredDate')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="shippedDate">Shipped Date</label>
                        <input type="date" id="shippedDate" name="shippedDate" value="{{ $order->shippedDate ? $order->shippedDate->format('Y-m-d') : '' }}">
                        @error('shippedDate')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="Pending" {{ $order->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Processing" {{ $order->status === 'Processing' ? 'selected' : '' }}>Processing</option>
                            <option value="Completed" {{ $order->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Shipped" {{ $order->status === 'Shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="Cancelled" {{ $order->status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <!-- Selected Vehicles Summary -->
                    <div class="selected-vehicles" id="selectedVehiclesSummary"></div>

                    <!-- Stock Warnings -->
                    <div class="stock-warnings" id="stockWarnings"></div>

                    <!-- Vehicles Selection -->
                    <div class="vehicles-section">
                        <h3>Update Vehicles in Order</h3>
                        @if(count($vehiclesByType) > 0)
                            @foreach($vehiclesByType as $type => $vehiclesOfType)
                                <div class="vehicle-type-group">
                                    <label class="vehicle-type-label">{{ $type }}</label>
                                    <div class="vehicle-items">
                                        @foreach($vehiclesOfType as $vehicle)
                                            <div class="vehicle-item">
                                                <input type="checkbox" name="vehicles[]" value="{{ $vehicle->productCode }}" 
                                                    class="vehicle-checkbox" data-product-id="{{ $vehicle->productCode }}" 
                                                    data-product-name="{{ $vehicle->productName }}"
                                                    data-stock="{{ $vehicle->quantityInStock }}"
                                                    {{ in_array($vehicle->productCode, $selectedVehicles) ? 'checked' : '' }}>
                                                <div class="vehicle-info">
                                                    <div class="vehicle-name">{{ $vehicle->productName }}</div>
                                                    <div class="vehicle-details">
                                                        Code: {{ $vehicle->productCode }} | Price: ${{ number_format($vehicle->MSRP, 2) }}
                                                        <span class="stock-ok" style="margin-left: 10px;">📦 {{ $vehicle->quantityInStock }} in stock</span>
                                                    </div>
                                                </div>
                                                <div class="quantity-group">
                                                    <label for="qty-{{ $vehicle->productCode }}">Qty:</label>
                                                    <input type="number" id="qty-{{ $vehicle->productCode }}" 
                                                        name="quantities[]" value="1" min="1" 
                                                        class="vehicle-quantity" 
                                                        {{ in_array($vehicle->productCode, $selectedVehicles) ? '' : 'disabled' }}>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div style="color: #888; font-size: 14px; padding: 16px; background: #fff; border-radius: 6px; text-align: center;">
                                No vehicles available. Please add vehicles first.
                            </div>
                        @endif
                        @error('vehicles')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="comments">Comments</label>
                        <textarea id="comments" name="comments" style="width: 100%; padding: 10px 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; font-family: inherit;" placeholder="Add any comments or notes...">{{ $order->comments }}</textarea>
                        @error('comments')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-dark">Update Order</button>
                        <a href="{{ route('orders.index') }}" class="btn btn-outline">Cancel</a>
                    </div>
                </form>
            </div>

        </div><!-- /content -->
    </div><!-- /main -->

    <script>
        // Initialize checked vehicles on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateSelectedVehiclesSummary();
        });

        document.querySelectorAll('.vehicle-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const quantityInput = document.getElementById('qty-' + this.dataset.productId);
                quantityInput.disabled = !this.checked;
                
                // Reset quantity to 1 when unchecked
                if (!this.checked) {
                    quantityInput.value = '1';
                }
                
                updateSelectedVehiclesSummary();
                checkStockWarnings();
            });
        });

        document.querySelectorAll('.vehicle-quantity').forEach(input => {
            // Use input event for real-time updates
            input.addEventListener('input', function() {
                checkStockWarnings();
            });
            
            // Also use change event for compatibility
            input.addEventListener('change', function() {
                updateSelectedVehiclesSummary();
                checkStockWarnings();
            });
        });

        function updateSelectedVehiclesSummary() {
            const selected = [];
            document.querySelectorAll('.vehicle-checkbox:checked').forEach(checkbox => {
                const qty = document.getElementById('qty-' + checkbox.dataset.productId).value;
                selected.push(`${checkbox.dataset.productName} (Qty: ${qty})`);
            });

            const summary = document.getElementById('selectedVehiclesSummary');
            if (selected.length > 0) {
                summary.classList.add('show');
                summary.innerHTML = `<h4>🚗 Selected Vehicles (${selected.length}):</h4>` + 
                    selected.map(s => `<div class="selected-vehicle-item">✓ ${s}</div>`).join('');
            } else {
                summary.classList.remove('show');
            }
        }

        function checkStockWarnings() {
            const warnings = [];
            document.querySelectorAll('.vehicle-checkbox:checked').forEach(checkbox => {
                const productId = checkbox.dataset.productId;
                const productName = checkbox.dataset.productName;
                const stock = parseInt(checkbox.dataset.stock) || 0;
                const qtyInput = document.getElementById('qty-' + productId);
                const qty = parseInt(qtyInput.value) || 0;
                
                // Show warning if quantity exceeds stock
                if (qty > stock) {
                    warnings.push(`⚠️ <strong>${productName}</strong>: Only ${stock} in stock (trying to order ${qty})`);
                }
            });

            const warningsDiv = document.getElementById('stockWarnings');
            if (warnings.length > 0) {
                warningsDiv.classList.add('show');
                warningsDiv.innerHTML = warnings.map(w => `<div class="stock-warning-item">${w}</div>`).join('');
            } else {
                warningsDiv.classList.remove('show');
            }
        }

        // Check warnings on page load in case any pre-filled values exceed stock
        window.addEventListener('DOMContentLoaded', function() {
            checkStockWarnings();
            updateSelectedVehiclesSummary();
        });
    </script>

</body>
</html>
