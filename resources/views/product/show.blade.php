<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Details - Classic Model Cars</title>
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
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">Classic Model Cars</div>
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('orders.index') }}">Orders</a>
            <a href="{{ route('vehicles.index') }}" class="active">Vehicles</a>
            <a href="{{ route('customers.index') }}">Customers</a>
        </nav>
    </aside>

    <!-- Main -->
    <div class="main">

        <!-- Top Bar -->
        <div class="topbar">
            <span>View vehicle details</span>
            <span>Admin</span>
        </div>

        <!-- Content -->
        <div class="content">

            <div class="page-header">
                <h1>Vehicle Details</h1>
                <p>{{ $vehicle->productName }}</p>
            </div>

            <!-- Detail Card -->
            <div class="detail-container">
                <div class="detail-row">
                    <span class="detail-label">Product Code:</span>
                    <span class="detail-value">{{ $vehicle->productCode }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Vehicle Name:</span>
                    <span class="detail-value">{{ $vehicle->productName }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Category:</span>
                    <span class="detail-value">{{ $vehicle->productLine }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Scale:</span>
                    <span class="detail-value">{{ $vehicle->productScale }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Vendor:</span>
                    <span class="detail-value">{{ $vehicle->productVendor }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Description:</span>
                    <span class="detail-value">{{ $vehicle->productDescription }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Quantity in Stock:</span>
                    <span class="detail-value">{{ $vehicle->quantityInStock }} units</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Buy Price:</span>
                    <span class="detail-value">${{ number_format($vehicle->buyPrice, 2) }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">MSRP (Retail Price):</span>
                    <span class="detail-value">${{ number_format($vehicle->MSRP, 2) }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Profit Margin:</span>
                    <span class="detail-value">{{ number_format((($vehicle->MSRP - $vehicle->buyPrice) / $vehicle->MSRP) * 100, 2) }}%</span>
                </div>

                @if($vehicle->modelYear || $vehicle->make || $vehicle->model || $vehicle->trim || $vehicle->bodyType || $vehicle->color || $vehicle->engineType || $vehicle->transmission || $vehicle->fuelType || $vehicle->horsepower || $vehicle->features)
                    <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #f0f0f0;">
                        <div style="font-size: 13px; color: #888; font-weight: 500; margin-bottom: 16px;">Additional Specifications</div>

                        @if($vehicle->modelYear)
                            <div class="detail-row">
                                <span class="detail-label">Model Year:</span>
                                <span class="detail-value">{{ $vehicle->modelYear }}</span>
                            </div>
                        @endif

                        @if($vehicle->make)
                            <div class="detail-row">
                                <span class="detail-label">Make:</span>
                                <span class="detail-value">{{ $vehicle->make }}</span>
                            </div>
                        @endif

                        @if($vehicle->model)
                            <div class="detail-row">
                                <span class="detail-label">Model:</span>
                                <span class="detail-value">{{ $vehicle->model }}</span>
                            </div>
                        @endif

                        @if($vehicle->trim)
                            <div class="detail-row">
                                <span class="detail-label">Trim:</span>
                                <span class="detail-value">{{ $vehicle->trim }}</span>
                            </div>
                        @endif

                        @if($vehicle->bodyType)
                            <div class="detail-row">
                                <span class="detail-label">Body Type:</span>
                                <span class="detail-value">{{ $vehicle->bodyType }}</span>
                            </div>
                        @endif

                        @if($vehicle->color)
                            <div class="detail-row">
                                <span class="detail-label">Color:</span>
                                <span class="detail-value">{{ $vehicle->color }}</span>
                            </div>
                        @endif

                        @if($vehicle->engineType)
                            <div class="detail-row">
                                <span class="detail-label">Engine Type:</span>
                                <span class="detail-value">{{ $vehicle->engineType }}</span>
                            </div>
                        @endif

                        @if($vehicle->engineDisplacement)
                            <div class="detail-row">
                                <span class="detail-label">Engine Displacement:</span>
                                <span class="detail-value">{{ $vehicle->engineDisplacement }}L</span>
                            </div>
                        @endif

                        @if($vehicle->transmission)
                            <div class="detail-row">
                                <span class="detail-label">Transmission:</span>
                                <span class="detail-value">{{ $vehicle->transmission }}</span>
                            </div>
                        @endif

                        @if($vehicle->fuelType)
                            <div class="detail-row">
                                <span class="detail-label">Fuel Type:</span>
                                <span class="detail-value">{{ $vehicle->fuelType }}</span>
                            </div>
                        @endif

                        @if($vehicle->horsepower)
                            <div class="detail-row">
                                <span class="detail-label">Horsepower:</span>
                                <span class="detail-value">{{ $vehicle->horsepower }} hp</span>
                            </div>
                        @endif

                        @if($vehicle->features)
                            <div class="detail-row">
                                <span class="detail-label">Features:</span>
                                <span class="detail-value">{{ $vehicle->features }}</span>
                            </div>
                        @endif
                    </div>
                @endif

            <!-- Actions -->
            <div class="actions">
                <a href="{{ route('vehicles.edit', $vehicle->productCode) }}" class="btn btn-dark">Edit Vehicle</a>
                <a href="{{ route('vehicles.index') }}" class="btn btn-outline">Back to Vehicles</a>
            </div>

        </div><!-- /content -->
    </div><!-- /main -->

</body>
</html>
