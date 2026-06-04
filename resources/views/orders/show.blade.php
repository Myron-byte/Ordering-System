<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Order - Classic Model Cars</title>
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

        /* ── Detail Container ── */
        .detail-container {
            background: white;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            max-width: 600px;
            margin-bottom: 24px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 16px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-size: 14px;
            font-weight: 500;
            color: #888;
            min-width: 150px;
        }

        .detail-value {
            font-size: 14px;
            color: #333;
            font-weight: 500;
        }

        /* ── Status Badge ── */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-completed {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .badge-pending {
            background-color: #fff8e1;
            color: #f59e0b;
        }

        .badge-processing {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .badge-cancelled {
            background-color: #fce4ec;
            color: #c62828;
        }

        .badge-shipped {
            background-color: #e0f2f1;
            color: #00695c;
        }

        /* ── Actions ── */
        .actions {
            display: flex;
            gap: 12px;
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

        .btn-danger {
            background-color: #c62828;
            color: white;
        }

        /* ── Order Items Table ── */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            overflow: hidden;
            margin-bottom: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead {
            background-color: #f8f9fa;
        }

        thead th {
            padding: 14px 20px;
            text-align: left;
            font-weight: 600;
            color: #555;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 1px solid #eee;
        }

        tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.15s;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background-color: #fafbfc;
        }

        tbody td {
            padding: 14px 20px;
            color: #333;
        }

        .vehicle-type-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 16px;
            font-size: 11px;
            font-weight: 600;
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .price-cell {
            font-weight: 500;
            color: #2e7d32;
        }

        .order-summary {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            max-width: 300px;
            margin-left: auto;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }

        .summary-row:last-child {
            border-bottom: none;
            font-weight: 600;
            font-size: 16px;
            color: #1a1f2e;
            margin-top: 8px;
            padding-top: 12px;
            border-top: 2px solid #f0f0f0;
        }

        .summary-row.total-row {
            color: #2e7d32;
        }

        .no-items {
            background: white;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            color: #888;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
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
            <a href="{{ route('offices.index') }}">Offices</a>
            <a href="{{ route('employees.index') }}">Employees</a>
            <a href="{{ route('payments.index') }}">Payments</a>
        </nav>
    </aside>

    <!-- Main -->
    <div class="main">

        <!-- Top Bar -->
        <div class="topbar">
            <span>View order details</span>
            <span>Admin</span>
        </div>

        <!-- Content -->
        <div class="content">

            <div class="page-header">
                <h1>Order Details</h1>
                <p>#{{ $order->orderNumber }} - Customer: {{ $order->customer->customerName }}</p>
            </div>

            <!-- Detail Card -->
            <div class="detail-container">
                <div class="detail-row">
                    <span class="detail-label">Order Number:</span>
                    <span class="detail-value">{{ $order->orderNumber }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Customer:</span>
                    <span class="detail-value">{{ $order->customer->customerName }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Order Date:</span>
                    <span class="detail-value">{{ $order->orderDate->format('Y-m-d') }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Required Date:</span>
                    <span class="detail-value">{{ $order->requiredDate->format('Y-m-d') }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Shipped Date:</span>
                    <span class="detail-value">{{ $order->shippedDate ? $order->shippedDate->format('Y-m-d') : 'Not Shipped' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value">
                        <span class="badge badge-{{ strtolower($order->status) }}">
                            {{ $order->status }}
                        </span>
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Comments:</span>
                    <span class="detail-value">{{ $order->comments ?? 'No comments' }}</span>
                </div>
            </div>

            <!-- Order Details Table -->
            @if($order->orderDetails->count() > 0)
            <div style="margin-top: 32px;">
                <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 16px;">� Vehicles Ordered ({{ $order->orderDetails->count() }} item{{ $order->orderDetails->count() !== 1 ? 's' : '' }})</h3>
                <div style="display: grid; grid-template-columns: 1fr 300px; gap: 24px;">
                    <div class="card">
                        <table>
                            <thead>
                                <tr>
                                    <th>Vehicle Name</th>
                                    <th>Type</th>
                                    <th>Qty</th>
                                    <th>Price Each</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderDetails as $detail)
                                <tr>
                                    <td>
                                        <div style="font-weight: 500;">{{ $detail->product->productName ?? 'N/A' }}</div>
                                        <div style="font-size: 12px; color: #888; margin-top: 2px;">{{ $detail->productCode }}</div>
                                    </td>
                                    <td>
                                        <span class="vehicle-type-badge">{{ $detail->product->productLine ?? 'N/A' }}</span>
                                    </td>
                                    <td style="text-align: center; font-weight: 500;">{{ $detail->quantityOrdered }}</td>
                                    <td class="price-cell">${{ number_format($detail->priceEach, 2) }}</td>
                                    <td class="price-cell">${{ number_format($detail->quantityOrdered * $detail->priceEach, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Order Summary -->
                    <div class="order-summary">
                        <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 16px; color: #1a1f2e;">Order Summary</h4>
                        
                        <div class="summary-row">
                            <span>Items:</span>
                            <span>{{ $order->orderDetails->count() }}</span>
                        </div>

                        <div class="summary-row">
                            <span>Total Quantity:</span>
                            <span>{{ $order->orderDetails->sum('quantityOrdered') }}</span>
                        </div>

                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span>${{ number_format($order->orderDetails->sum(function($detail) { return $detail->quantityOrdered * $detail->priceEach; }), 2) }}</span>
                        </div>

                        <div class="summary-row total-row">
                            <span>Total Amount:</span>
                            <span>${{ number_format($order->orderDetails->sum(function($detail) { return $detail->quantityOrdered * $detail->priceEach; }), 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="no-items">
                <div style="font-size: 16px; font-weight: 500; margin-bottom: 8px;">📭 No Vehicles in This Order</div>
                <div style="font-size: 14px; color: #999;">This order doesn't have any vehicles yet. <a href="{{ route('orders.edit', $order->orderNumber) }}" style="color: #1a1f2e; font-weight: 500;">Add vehicles</a></div>
            </div>
            @endif

            <!-- Actions -->
            <div class="actions">
                <a href="{{ route('orders.edit', $order->orderNumber) }}" class="btn btn-dark">Edit Order</a>
                <a href="{{ route('orders.index') }}" class="btn btn-outline">Back to Orders</a>
            </div>

        </div><!-- /content -->
    </div><!-- /main -->

</body>
</html>
