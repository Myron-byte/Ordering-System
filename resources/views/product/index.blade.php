<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicles - Classic Model Cars</title>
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

        /* ── Button ── */
        .btn {
            padding: 9px 18px;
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

        /* ── Categories Grid ── */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .category-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            overflow: hidden;
            transition: box-shadow 0.3s;
        }

        .category-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .category-header {
            padding: 24px;
            border-bottom: 1px solid #f0f0f0;
        }

        .category-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 12px;
        }

        .category-novels .category-icon {
            background-color: #e8d5f2;
        }

        .category-manga .category-icon {
            background-color: #f2d5d5;
        }

        .category-comics .category-icon {
            background-color: #d5e8f2;
        }

        .category-header h2 {
            font-size: 18px;
            font-weight: 600;
            color: #1a1f2e;
            margin-bottom: 4px;
        }

        .category-header p {
            font-size: 13px;
            color: #888;
        }

        .category-count {
            display: inline-block;
            background-color: #f0f2f5;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            color: #555;
            margin-top: 8px;
        }

        .category-vehicles {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s;
        }

        .category-card.expanded .category-vehicles {
            max-height: 500px;
        }

        .vehicles-list {
            padding: 0;
        }

        .vehicle-item {
            padding: 12px 20px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.15s;
        }

        .vehicle-item:last-child {
            border-bottom: none;
        }

        .vehicle-item:hover {
            background-color: #fafbfc;
        }

        .vehicle-info {
            flex: 1;
        }

        .vehicle-code {
            font-size: 12px;
            color: #888;
            font-weight: 500;
        }

        .vehicle-name {
            font-size: 14px;
            color: #333;
            font-weight: 500;
            margin: 4px 0;
        }

        .vehicle-price {
            font-size: 13px;
            color: #1a1f2e;
            font-weight: 600;
        }

        .vehicle-actions {
            display: flex;
            gap: 8px;
            margin-left: 12px;
        }

        .action-btn {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid #ddd;
            background: white;
            color: #333;
            transition: all 0.15s;
            text-decoration: none;
            display: inline-block;
        }

        .action-btn:hover {
            background-color: #1a1f2e;
            color: white;
            border-color: #1a1f2e;
        }

        .toggle-btn {
            display: block;
            width: 100%;
            padding: 12px;
            text-align: center;
            background: white;
            border: none;
            border-top: 1px solid #f0f0f0;
            color: #1a1f2e;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .toggle-btn:hover {
            background-color: #f5f5f5;
        }

        .empty-message {
            padding: 20px;
            text-align: center;
            color: #888;
            font-size: 13px;
        }

        .add-button-section {
            text-align: center;
            margin-bottom: 24px;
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
            <a href="{{ route('offices.index') }}">Offices</a>
            <a href="{{ route('employees.index') }}">Employees</a>
            <a href="{{ route('payments.index') }}">Payments</a>
        </nav>
    </aside>

    <!-- Main -->
    <div class="main">

        <!-- Top Bar -->
        <div class="topbar">
            <span>Manage all model vehicles in inventory</span>
            <span>Admin</span>
        </div>

        <!-- Content -->
        <div class="content">

            <div class="page-header">
                <h1>Vehicles</h1>
                <p>View and manage all diecast model vehicles in your inventory</p>
            </div>

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            <!-- Add Vehicle Button -->
            <div class="add-button-section">
                <a href="{{ route('vehicles.create') }}" class="btn btn-dark">+ Add New Vehicle</a>
            </div>

            <!-- Categories Grid -->
            <div class="categories-grid">

                @forelse($productLines as $line)
                <div class="category-card" id="category-{{ str_replace(' ', '-', strtolower($line->productLine)) }}" style="border-top: 4px solid {{ $line->categoryColor }};">
                    <div class="category-header">
                        <div class="category-icon" style="background-color: {{ $line->categoryColor }}20;">{{ $line->categoryIcon }}</div>
                        <h2>{{ $line->productLine }}</h2>
                        <p>{{ $line->textDescription }}</p>
                        <span class="category-count">{{ $line->products->count() }} vehicles</span>
                    </div>
                    <div class="category-vehicles">
                        @if($line->products->count() > 0)
                            <div class="vehicles-list">
                                @foreach($line->products as $vehicle)
                                <div class="vehicle-item">
                                    <div class="vehicle-info">
                                        <div class="vehicle-code">{{ $vehicle->productCode }}</div>
                                        <div class="vehicle-name">{{ $vehicle->productName }}</div>
                                        <div class="vehicle-price">${{ number_format($vehicle->MSRP, 2) }}</div>
                                    </div>
                                    <div class="vehicle-actions">
                                        <a href="{{ route('vehicles.show', $vehicle->productCode) }}" class="action-btn">View</a>
                                        <a href="{{ route('vehicles.edit', $vehicle->productCode) }}" class="action-btn">Edit</a>
                                        <form action="{{ route('vehicles.destroy', $vehicle->productCode) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn" style="background-color: #fce4ec; color: #c62828; border-color: #f8bbd0;">Delete</button>
                                        </form>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-message">No vehicles in this category</div>
                        @endif
                    </div>
                    <button class="toggle-btn" onclick="toggleCategory('{{ str_replace(' ', '-', strtolower($line->productLine)) }}')">
                        <span id="toggle-{{ str_replace(' ', '-', strtolower($line->productLine)) }}">Show Vehicles</span>
                    </button>
                </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #888;">
                        <p>No vehicle categories found. Please add product lines first.</p>
                    </div>
                @endforelse

            </div><!-- /categories-grid -->

        </div><!-- /content -->
    </div><!-- /main -->

    <script>
        function toggleCategory(categorySlug) {
            const card = document.getElementById('category-' + categorySlug);
            const toggleBtn = document.getElementById('toggle-' + categorySlug);
            
            if (card) {
                card.classList.toggle('expanded');
                toggleBtn.textContent = card.classList.contains('expanded') ? 'Hide Vehicles' : 'Show Vehicles';
            }
        }
    </script>

</body>
</html>

