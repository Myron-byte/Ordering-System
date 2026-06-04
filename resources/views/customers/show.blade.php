<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details - Classic Model Cars</title>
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

        /* ── Orders Table ── */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            overflow: hidden;
            margin-top: 24px;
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
        }

        tbody tr:hover {
            background-color: #fafbfc;
        }

        tbody td {
            padding: 14px 20px;
            color: #333;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            margin-top: 32px;
            margin-bottom: 16px;
        }

        .empty-message {
            text-align: center;
            padding: 40px;
            color: #888;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">Classic Model Cars</div>
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('orders.index') }}">Orders</a>
            <a href="{{ route('vehicles.index') }}">Vehicles</a>
            <a href="{{ route('customers.index') }}" class="active">Customers</a>
            <a href="{{ route('offices.index') }}">Offices</a>
            <a href="{{ route('employees.index') }}">Employees</a>
            <a href="{{ route('payments.index') }}">Payments</a>
        </nav>
    </aside>

    <!-- Main -->
    <div class="main">

        <!-- Top Bar -->
        <div class="topbar">
            <span>View customer details</span>
            <span>Admin</span>
        </div>

        <!-- Content -->
        <div class="content">

            <div class="page-header">
                <h1>Customer Details</h1>
                <p>{{ $customer->customerName }}</p>
            </div>

            <!-- Detail Card -->
            <div class="detail-container">
                <div class="detail-row">
                    <span class="detail-label">Customer ID:</span>
                    <span class="detail-value">{{ $customer->customerNumber }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Company Name:</span>
                    <span class="detail-value">{{ $customer->customerName }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Contact Person:</span>
                    <span class="detail-value">{{ $customer->contactFirstName }} {{ $customer->contactLastName }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Phone:</span>
                    <span class="detail-value">{{ $customer->phone }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Address:</span>
                    <span class="detail-value">{{ $customer->addressLine1 }}{{ $customer->addressLine2 ? ', ' . $customer->addressLine2 : '' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">City:</span>
                    <span class="detail-value">{{ $customer->city }}{{ $customer->state ? ', ' . $customer->state : '' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Postal Code:</span>
                    <span class="detail-value">{{ $customer->postalCode ?? 'Not Registered' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Country:</span>
                    <span class="detail-value">{{ $customer->country }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Credit Limit:</span>
                    <span class="detail-value">${{ $customer->creditLimit ?? ' Not Registered' }}</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="actions">
                <a href="{{ route('customers.edit', $customer->customerNumber) }}" class="btn btn-dark">Edit Customer</a>
                <a href="{{ route('customers.index') }}" class="btn btn-outline">Back to Customers</a>
            </div>

            <!-- Related Orders -->
            <h2 class="section-title">Customer Orders</h2>
            <div class="card">
                @if($customer->orders->count() > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Order Date</th>
                                <th>Required Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customer->orders as $order)
                            <tr>
                                <td>{{ $order->orderNumber }}</td>
                                <td>{{ $order->orderDate->format('Y-m-d') }}</td>
                                <td>{{ $order->requiredDate->format('Y-m-d') }}</td>
                                <td>{{ $order->status }}</td>
                                <td>
                                    <a href="{{ route('orders.show', $order->orderNumber) }}" style="color: #1a1f2e; text-decoration: none;">View</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-message">
                        No orders found for this customer
                    </div>
                @endif
            </div>

        </div><!-- /content -->
    </div><!-- /main -->

</body>
</html>
