<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Office Details - Classic Model Cars</title>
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

        /* ── Details Container ── */
        .details-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }

        .card h3 {
            font-size: 18px;
            font-weight: 600;
            color: #1a1f2e;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f0f0f0;
        }

        .detail-row {
            margin-bottom: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .detail-label {
            font-size: 13px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .detail-value {
            font-size: 15px;
            color: #1a1f2e;
            text-align: right;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #f0f0f0;
        }

        .btn {
            flex: 1;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: opacity 0.2s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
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

        /* ── Table ── */
        .full-width {
            grid-column: 1 / -1;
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
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: #555;
            font-size: 12px;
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
            padding: 12px 16px;
            color: #333;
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
            <a href="{{ route('customers.index') }}">Customers</a>
            <a href="{{ route('offices.index') }}" class="active">Offices</a>
            <a href="{{ route('employees.index') }}">Employees</a>
            <a href="{{ route('payments.index') }}">Payments</a>
        </nav>
    </aside>

    <!-- Main -->
    <div class="main">

        <!-- Top Bar -->
        <div class="topbar">
            <span>Office Details</span>
            <span>Admin</span>
        </div>

        <!-- Content -->
        <div class="content">

            <div class="page-header">
                <h1>{{ $office->officeCode }}</h1>
                <p>{{ $office->city }}, {{ $office->country }}</p>
            </div>

            <!-- Details Container -->
            <div class="details-container">

                <!-- Office Information -->
                <div class="card">
                    <h3>Office Information</h3>
                    <div class="detail-row">
                        <span class="detail-label">Office Code</span>
                        <span class="detail-value">{{ $office->officeCode }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">City</span>
                        <span class="detail-value">{{ $office->city }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Territory</span>
                        <span class="detail-value">{{ $office->territory }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Country</span>
                        <span class="detail-value">{{ $office->country }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Phone</span>
                        <span class="detail-value">{{ $office->phone }}</span>
                    </div>
                </div>

                <!-- Address Information -->
                <div class="card">
                    <h3>Address</h3>
                    <div class="detail-row">
                        <span class="detail-label">Address Line 1</span>
                        <span class="detail-value">{{ $office->addressLine1 }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Address Line 2</span>
                        <span class="detail-value">{{ $office->addressLine2 ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">State</span>
                        <span class="detail-value">{{ $office->state ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Postal Code</span>
                        <span class="detail-value">{{ $office->postalCode ?? 'N/A' }}</span>
                    </div>
                </div>

                <!-- Employees -->
                <div class="card full-width">
                    <h3>Employees ({{ $office->employees->count() }})</h3>
                    @if($office->employees->count() > 0)
                        <table>
                            <thead>
                                <tr>
                                    <th>Employee Number</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Job Title</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($office->employees as $employee)
                                <tr>
                                    <td>{{ $employee->employeeNumber }}</td>
                                    <td>{{ $employee->firstName }} {{ $employee->lastName }}</td>
                                    <td>{{ $employee->email }}</td>
                                    <td>{{ $employee->jobTitle }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p style="text-align: center; color: #999; padding: 20px;">No employees assigned to this office</p>
                    @endif
                </div>

                <!-- Actions -->
                <div class="card full-width">
                    <div class="btn-group">
                        <a href="{{ route('offices.edit', $office->officeCode) }}" class="btn btn-dark">Edit Office</a>
                        <a href="{{ route('offices.index') }}" class="btn btn-outline">Back to Offices</a>
                    </div>
                </div>

            </div>

        </div><!-- /content -->
    </div><!-- /main -->

</body>
</html>
