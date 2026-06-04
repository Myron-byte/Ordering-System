<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Vehicle - Classic Model Cars</title>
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
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #1a1f2e;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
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

        .readonly-field {
            background-color: #f5f5f5;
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
            <a href="{{ route('vehicles.index') }}" class="active">Vehicles</a>
            <a href="{{ route('customers.index') }}">Customers</a>
        </nav>
    </aside>

    <!-- Main -->
    <div class="main">

        <!-- Top Bar -->
        <div class="topbar">
            <span>Update vehicle information</span>
            <span>Admin</span>
        </div>

        <!-- Content -->
        <div class="content">

            <div class="page-header">
                <h1>Edit Vehicle</h1>
                <p>Update vehicle details</p>
            </div>

            <!-- Form -->
            <div class="form-container">
                <form action="{{ route('vehicles.update', $vehicle->productCode) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="productCode">Product Code</label>
                        <input type="text" id="productCode" value="{{ $vehicle->productCode }}" class="readonly-field" readonly>
                    </div>

                    <div class="form-group">
                        <label for="productName">Vehicle Name *</label>
                        <input type="text" id="productName" name="productName" value="{{ $vehicle->productName }}" required>
                        @error('productName')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="productLine">Product Line (Category) *</label>
                        <select id="productLine" name="productLine" required>
                            <option value="Classic Cars" {{ $vehicle->productLine === 'Classic Cars' ? 'selected' : '' }}>Classic Cars</option>
                            <option value="Motorcycles" {{ $vehicle->productLine === 'Motorcycles' ? 'selected' : '' }}>Motorcycles</option>
                            <option value="Planes" {{ $vehicle->productLine === 'Planes' ? 'selected' : '' }}>Planes</option>
                            <option value="Ships" {{ $vehicle->productLine === 'Ships' ? 'selected' : '' }}>Ships</option>
                            <option value="Trains" {{ $vehicle->productLine === 'Trains' ? 'selected' : '' }}>Trains</option>
                        </select>
                        @error('productLine')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="productScale">Product Scale</label>
                        <input type="text" id="productScale" name="productScale" value="{{ $vehicle->productScale }}" placeholder="e.g., 1:10">
                        @error('productScale')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="productVendor">Vendor</label>
                        <input type="text" id="productVendor" name="productVendor" value="{{ $vehicle->productVendor }}">
                        @error('productVendor')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="productDescription">Description *</label>
                        <textarea id="productDescription" name="productDescription" rows="4" required>{{ $vehicle->productDescription }}</textarea>
                        @error('productDescription')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="buyPrice">Buy Price *</label>
                            <input type="number" id="buyPrice" name="buyPrice" value="{{ $vehicle->buyPrice }}" step="0.01" required>
                            @error('buyPrice')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="MSRP">MSRP (Retail Price) *</label>
                            <input type="number" id="MSRP" name="MSRP" value="{{ $vehicle->MSRP }}" step="0.01" required>
                            @error('MSRP')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="quantityInStock">Quantity in Stock *</label>
                        <input type="number" id="quantityInStock" name="quantityInStock" value="{{ $vehicle->quantityInStock }}" min="0" required>
                        @error('quantityInStock')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <!-- Optional Vehicle Specification Fields -->
                    <hr style="margin: 24px 0; border: none; border-top: 1px solid #e0e0e0;">
                    <div style="margin-bottom: 16px; font-size: 13px; color: #888; font-weight: 500;">Optional Vehicle Specifications</div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="modelYear">Model Year</label>
                            <input type="number" id="modelYear" name="modelYear" value="{{ $vehicle->modelYear }}" min="1900" max="2099">
                            @error('modelYear')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="make">Make</label>
                            <input type="text" id="make" name="make" value="{{ $vehicle->make }}">
                            @error('make')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="model">Model</label>
                            <input type="text" id="model" name="model" value="{{ $vehicle->model }}">
                            @error('model')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="trim">Trim</label>
                            <input type="text" id="trim" name="trim" value="{{ $vehicle->trim }}">
                            @error('trim')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="bodyType">Body Type</label>
                            <input type="text" id="bodyType" name="bodyType" value="{{ $vehicle->bodyType }}">
                            @error('bodyType')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="color">Color</label>
                            <input type="text" id="color" name="color" value="{{ $vehicle->color }}">
                            @error('color')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="engineType">Engine Type</label>
                            <input type="text" id="engineType" name="engineType" value="{{ $vehicle->engineType }}">
                            @error('engineType')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="engineDisplacement">Engine Displacement</label>
                            <input type="number" id="engineDisplacement" name="engineDisplacement" value="{{ $vehicle->engineDisplacement }}" step="0.1" min="0.5" max="10">
                            @error('engineDisplacement')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="transmission">Transmission</label>
                            <input type="text" id="transmission" name="transmission" value="{{ $vehicle->transmission }}">
                            @error('transmission')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="fuelType">Fuel Type</label>
                            <input type="text" id="fuelType" name="fuelType" value="{{ $vehicle->fuelType }}">
                            @error('fuelType')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="horsepower">Horsepower</label>
                        <input type="number" id="horsepower" name="horsepower" value="{{ $vehicle->horsepower }}" min="50" max="1000">
                        @error('horsepower')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="features">Features</label>
                        <textarea id="features" name="features" rows="3">{{ $vehicle->features }}</textarea>
                        @error('features')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-dark">Update Vehicle</button>
                        <a href="{{ route('vehicles.index') }}" class="btn btn-outline">Cancel</a>
                    </div>
                </form>
            </div>

        </div><!-- /content -->
    </div><!-- /main -->

</body>
</html>
