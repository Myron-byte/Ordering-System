<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Vehicle - The Classic Club</title>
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

        /* ── Category Helper ── */
        .category-helper {
            display: none;
            padding: 12px;
            border-radius: 8px;
            margin-top: 8px;
            font-size: 13px;
            font-weight: 500;
        }

        .category-helper.active {
            display: block;
        }

        .category-helper.novels {
            background-color: #e8d5f2;
            color: #6a1b9a;
            border-left: 4px solid #6a1b9a;
        }

        .category-helper.manga {
            background-color: #f2d5d5;
            color: #c62828;
            border-left: 4px solid #c62828;
        }

        .category-helper.comics {
            background-color: #d5e8f2;
            color: #01579b;
            border-left: 4px solid #01579b;
        }

        .category-helper.invalid {
            background-color: #fff3e0;
            color: #e65100;
            border-left: 4px solid #e65100;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">The Classic Club</div>
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('orders.index') }}">Orders</a>
            <a href="{{ route('vehicles.index') }}" class="active">Vehicles</a>
            <a href="{{ route('customers.index') }}">Customers</a>
            <a href="{{ route('offices.index') }}">Offices</a>
            <a href="{{ route('employees.index') }}">Employees</a>
            <a href="{{ route('payments.index') }}" class="active">Payments</a>
        </nav>
    </aside>

    <!-- Main -->
    <div class="main">

        <!-- Top Bar -->
        <div class="topbar">
            <span>Add a new vehicle model to inventory</span>
            <span>Admin</span>
        </div>

        <!-- Content -->
        <div class="content">

            <div class="page-header">
                <h1>Add New Vehicle</h1>
                <p>Add a new diecast model vehicle to your inventory</p>
            </div>

            <!-- Form -->
            <div class="form-container">
                <form action="{{ route('vehicles.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="productCode">Product Code *</label>
                        <input type="text" id="productCode" name="productCode" placeholder="S10_1949" required>
                        @error('productCode')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="productName">Vehicle Name *</label>
                        <input type="text" id="productName" name="productName" placeholder="e.g., 1952 Alpine Renault 1300" required>
                        @error('productName')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="productLine">Product Line (Category) *</label>
                        <select id="productLine" name="productLine" required>
                            <option value="">-- Select a category --</option>
                            <option value="Classic Cars">Classic Cars</option>
                            <option value="Motorcycles">Motorcycles</option>
                            <option value="Planes">Planes</option>
                            <option value="Ships">Ships</option>
                            <option value="Trains">Trains</option>
                        </select>
                        @error('productLine')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="productScale">Product Scale</label>
                            <input type="text" id="productScale" name="productScale" placeholder="1:10">
                            @error('productScale')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="productVendor">Vendor</label>
                            <input type="text" id="productVendor" name="productVendor" placeholder="Manufacturer name">
                            @error('productVendor')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="productDescription">Description *</label>
                        <textarea id="productDescription" name="productDescription" rows="4" placeholder="Enter vehicle description" required></textarea>
                        @error('productDescription')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="buyPrice">Buy Price *</label>
                            <input type="number" id="buyPrice" name="buyPrice" placeholder="0.00" step="0.01" required>
                            @error('buyPrice')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="MSRP">MSRP (Retail Price) *</label>
                            <input type="number" id="MSRP" name="MSRP" placeholder="0.00" step="0.01" required>
                            @error('MSRP')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="quantityInStock">Quantity in Stock *</label>
                        <input type="number" id="quantityInStock" name="quantityInStock" placeholder="0" min="0" required>
                        @error('quantityInStock')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <!-- Optional Vehicle Specification Fields -->
                    <hr style="margin: 24px 0; border: none; border-top: 1px solid #e0e0e0;">
                    <div style="margin-bottom: 16px; font-size: 13px; color: #888; font-weight: 500;">Optional Vehicle Specifications</div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="modelYear">Model Year</label>
                            <input type="number" id="modelYear" name="modelYear" placeholder="e.g., 2024" min="1900" max="2099">
                            @error('modelYear')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="make">Make</label>
                            <input type="text" id="make" name="make" placeholder="e.g., Honda">
                            @error('make')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="model">Model</label>
                            <input type="text" id="model" name="model" placeholder="e.g., Accord">
                            @error('model')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="trim">Trim</label>
                            <input type="text" id="trim" name="trim" placeholder="e.g., EX">
                            @error('trim')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="bodyType">Body Type</label>
                            <input type="text" id="bodyType" name="bodyType" placeholder="e.g., Sedan">
                            @error('bodyType')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="color">Color</label>
                            <input type="text" id="color" name="color" placeholder="e.g., Pearl White">
                            @error('color')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="engineType">Engine Type</label>
                            <input type="text" id="engineType" name="engineType" placeholder="e.g., V6">
                            @error('engineType')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="engineDisplacement">Engine Displacement</label>
                            <input type="number" id="engineDisplacement" name="engineDisplacement" placeholder="e.g., 3.5" step="0.1" min="0.5" max="10">
                            @error('engineDisplacement')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="transmission">Transmission</label>
                            <input type="text" id="transmission" name="transmission" placeholder="e.g., Automatic">
                            @error('transmission')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="fuelType">Fuel Type</label>
                            <input type="text" id="fuelType" name="fuelType" placeholder="e.g., Petrol">
                            @error('fuelType')<span class="error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="horsepower">Horsepower</label>
                        <input type="number" id="horsepower" name="horsepower" placeholder="e.g., 355" min="50" max="1000">
                        @error('horsepower')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="features">Features</label>
                        <textarea id="features" name="features" rows="3" placeholder="Optional: List vehicle features"></textarea>
                        @error('features')<span class="error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-dark">Add Vehicle</button>
                        <a href="{{ route('vehicles.index') }}" class="btn btn-outline">Cancel</a>
                    </div>
                </form>
            </div>

        </div><!-- /content -->
    </div><!-- /main -->

    <script>
        // Product code format validation and guidance
        document.getElementById('productCode').addEventListener('input', function() {
            const code = this.value.toUpperCase().trim();
            console.log('Product code entered:', code);
            // Format examples: S10_1949, S12_1678, S18_2016
        });
    </script>

</body>
</html>
