<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - Classic Model Cars</title>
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

        /* ── Alert ── */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }

        .alert-error {
            background-color: #fce4ec;
            color: #c62828;
            border: 1px solid #f8bbd0;
        }

        /* ── Filter & Search Bar ── */
        .toolbar {
            background: white;
            border-radius: 12px;
            padding: 16px 20px;
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 20px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }

        .search-input {
            flex: 1;
            padding: 9px 14px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .search-input:focus {
            border-color: #1a1f2e;
        }

        .filter-select {
            padding: 9px 14px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: white;
            cursor: pointer;
            color: #333;
        }

        .btn {
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: opacity 0.2s;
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

        /* ── Orders Table ── */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            overflow: hidden;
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

        /* ── Status Badges ── */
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

        /* ── Action Buttons ── */
        .action-btn {
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid #ddd;
            background: white;
            color: #333;
            margin-right: 4px;
            transition: all 0.15s;
        }

        .action-btn:hover {
            background-color: #1a1f2e;
            color: white;
            border-color: #1a1f2e;
        }

        .action-btn-danger {
            background-color: #fce4ec;
            color: #c62828;
            border: 1px solid #f8bbd0;
        }

        .action-btn-danger:hover {
            background-color: #c62828;
            color: white;
            border-color: #c62828;
        }

        /* ── Pagination ── */
        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 20px;
            border-top: 1px solid #eee;
            font-size: 13px;
            color: #777;
        }

        .pagination-buttons {
            display: flex;
            gap: 0;
            align-items: center;
        }

        .pagination-custom {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 4px;
        }

        .pagination-custom .page-item {
            display: inline-block;
        }

        .pagination-custom .page-item.disabled .page-link {
            opacity: 0.5;
            cursor: not-allowed;
            color: #ccc;
        }

        .pagination-custom .page-link {
            display: inline-block;
            padding: 6px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: white;
            color: #333;
            font-size: 12px;
            text-decoration: none;
            transition: all 0.2s ease;
            min-width: 36px;
            text-align: center;
            line-height: 1.4;
        }

        .pagination-custom .page-link:hover:not(.disabled) {
            background-color: #f0f2f5;
            border-color: #1a1f2e;
            color: #1a1f2e;
        }

        .pagination-custom .page-item.active .page-link {
            background-color: #1a1f2e;
            border-color: #1a1f2e;
            color: white;
            cursor: default;
        }

        .pagination-custom .page-link:contains('‹'),
        .pagination-custom .page-link:contains('›') {
            font-size: 14px;
            padding: 6px 8px;
            min-width: auto;
        }

        /* ── Vehicles Preview ── */
        .vehicles-preview {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            align-items: center;
        }

        .vehicle-tag {
            display: inline-block;
            padding: 3px 10px;
            background-color: #e3f2fd;
            color: #1565c0;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .vehicle-tag.more {
            background-color: #f5f5f5;
            color: #666;
            padding: 3px 8px;
        }

        .no-vehicles {
            color: #999;
            font-size: 12px;
            font-style: italic;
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
            <span>Manage and track all vehicle orders</span>
            <span>Admin</span>
        </div>

        <!-- Content -->
        <div class="content">

            <div class="page-header">
                <h1>Orders</h1>
                <p>View and manage all customer orders</p>
            </div>

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            <!-- Toolbar -->
            <div class="toolbar">
                <input type="text" class="search-input" placeholder="Search by order number..." id="searchInput">

                <select class="filter-select" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="Pending">Pending</option>
                    <option value="Processing">Processing</option>
                    <option value="Completed">Completed</option>
                    <option value="Shipped">Shipped</option>
                    <option value="Cancelled">Cancelled</option>
                </select>

                <a href="{{ route('orders.create') }}" class="btn btn-dark">+ New Order</a>
            </div>

            <!-- Orders Table -->
            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>Order Number</th>
                            <th>Customer</th>
                            <th>Vehicles Ordered</th>
                            <th>Order Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $loop->iteration }}</strong></td>
                            <td>{{ $order->customer->customerName ?? 'N/A' }}</td>
                            <td>
                                @if($order->orderDetails->count() > 0)
                                    <div class="vehicles-preview">
                                        @foreach($order->orderDetails->take(2) as $detail)
                                            <span class="vehicle-tag" title="{{ $detail->product->productName }}">
                                                {{ $detail->quantityOrdered }}x {{ substr($detail->product->productName, 0, 12) }}{{ strlen($detail->product->productName) > 12 ? '...' : '' }}
                                            </span>
                                        @endforeach
                                        @if($order->orderDetails->count() > 2)
                                            <span class="vehicle-tag more">+{{ $order->orderDetails->count() - 2 }} more</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="no-vehicles">No vehicles</span>
                                @endif
                            </td>
                            <td>{{ $order->orderDate->format('M d, Y') }}</td>
                            <td>
                                <span class="badge badge-{{ strtolower($order->status) }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('orders.show', $order->orderNumber) }}" class="action-btn">View</a>
                                <a href="{{ route('orders.edit', $order->orderNumber) }}" class="action-btn">Edit</a>
                                <form action="{{ route('orders.destroy', $order->orderNumber) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn action-btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px;">No orders found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="pagination">
                    <span>Showing {{ $orders->count() }} of {{ $orders->total() }} orders</span>
                    <div class="pagination-buttons">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>

        </div><!-- /content -->
    </div><!-- /main -->

</body>
</html>
