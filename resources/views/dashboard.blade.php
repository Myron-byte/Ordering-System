@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="grid gap-6 md:grid-cols-4">
        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500">Total Orders</p>
            <h3 class="text-3xl font-bold mt-2">{{ $totalOrders }}</h3>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500">Pending Orders</p>
            <h3 class="text-3xl font-bold mt-2">{{ $pendingOrders }}</h3>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500">Available Products</p>
            <h3 class="text-3xl font-bold mt-2">{{ $totalProducts }}</h3>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500">Registered Users</p>
            <h3 class="text-3xl font-bold mt-2">{{ $totalUsers }}</h3>
        </div>
    </div>

    <div class="grid gap-6 mt-6 lg:grid-cols-2">
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Orders by Status</h3>
            <div id="orders-status-chart"></div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Vehicle Purchases by Category</h3>
            <div id="vehicle-purchases-chart"></div>
        </div>
    </div>

    <div class="grid gap-6 mt-6 lg:grid-cols-2">
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Recent Orders</h3>
            <div class="space-y-3 text-sm">
                @forelse($recentOrders as $order)
                    <div class="flex justify-between gap-4 border-b pb-2 last:border-b-0 last:pb-0">
                        <div>
                            <span class="font-medium">#{{ $order->orderNumber }}</span>
                            <span class="text-gray-500"> - {{ $order->customer->customerName ?? 'N/A' }}</span>
                            <div class="text-xs text-gray-400 mt-1">{{ $order->orderDate->format('M d, Y') }}</div>
                        </div>
                        <span class="text-right font-medium {{ $order->status === 'Completed' ? 'text-green-600' : ($order->status === 'Pending' ? 'text-yellow-600' : ($order->status === 'Processing' ? 'text-blue-600' : 'text-gray-600')) }}">
                            {{ $order->status }}
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No orders available yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Product Quantity</h3>
            <div class="text-sm text-gray-700 space-y-4">
                @if(!empty($stockByLine) && count($stockByLine) > 0)
                    <div class="space-y-4">
                        @foreach($stockByLine as $line)
                            <div class="border rounded p-3">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-semibold">{{ $line['productLine'] }}</p>
                                        <div class="text-xs text-gray-500">Top / Bottom product in this category</div>
                                    </div>

                                    <div class="flex-1 grid grid-cols-2 gap-6">
                                        <div>
                                            @if(!empty($line['top']))
                                                <p class="text-xs text-gray-500">Most in stock</p>
                                                <p class="font-medium">{{ $line['top']->productName }}</p>
                                                <p class="text-xs text-gray-400">{{ number_format($line['top']->quantityInStock) }} units</p>
                                            @else
                                                <p class="text-sm text-gray-500">No products</p>
                                            @endif
                                        </div>

                                        <div>
                                            @if(!empty($line['low']))
                                                <p class="text-xs text-gray-500">Least in stock</p>
                                                <p class="font-medium">{{ $line['low']->productName }}</p>
                                                <p class="text-xs text-gray-400">{{ number_format($line['low']->quantityInStock) }} units</p>
                                            @else
                                                <p class="text-sm text-gray-500">No products</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">No product data available.</p>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        (function(){
            const statusLabels = {!! json_encode(array_keys($orderStatusCounts ?? [])) !!};
            const statusSeries = {!! json_encode(array_values($orderStatusCounts ?? [])) !!};

            const statusOptions = {
                chart: { type: 'pie', height: 350 },
                labels: statusLabels,
                series: statusSeries,
                legend: { position: 'bottom' },
                responsive: [{
                    breakpoint: 640,
                    options: { chart: { width: '100%' }, legend: { position: 'bottom' } }
                }]
            };

            const statusChart = new ApexCharts(document.querySelector('#orders-status-chart'), statusOptions);
            statusChart.render();

            const vehicleLabels = {!! json_encode($vehicleLabels ?? []) !!};
            const vehicleSeries = {!! json_encode($vehicleSeries ?? []) !!};

            const vehicleOptions = {
                chart: { type: 'pie', height: 350 },
                labels: vehicleLabels,
                series: vehicleSeries,
                legend: { position: 'bottom' },
            };

            const vehicleChart = new ApexCharts(document.querySelector('#vehicle-purchases-chart'), vehicleOptions);
            vehicleChart.render();
        })();
    </script>
@endsection