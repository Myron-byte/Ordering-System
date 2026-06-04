@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="grid gap-6 md:grid-cols-4">
        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500">Total Orders</p>
            <h3 class="text-3xl font-bold mt-2">24</h3>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500">Pending Orders</p>
            <h3 class="text-3xl font-bold mt-2">7</h3>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500">Available Products</p>
            <h3 class="text-3xl font-bold mt-2">128</h3>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500">Registered Users</p>
            <h3 class="text-3xl font-bold mt-2">18</h3>
        </div>
    </div>

    <div class="grid gap-6 mt-6 lg:grid-cols-2">
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Recent Orders</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between border-b pb-2">
                    <span>#ORD-001 - BK001</span>
                    <span class="text-green-600">Completed</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span>#ORD-002 - MG002</span>
                    <span class="text-yellow-600">Pending</span>
                </div>
                <div class="flex justify-between">
                    <span>#ORD-003 - CB003</span>
                    <span class="text-blue-600">Processing</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold mb-4">System Notes</h3>
            <ul class="list-disc ml-5 text-sm text-gray-600 space-y-2">
                <li>Use this dashboard as your main landing page.</li>
                <li>Add CRUD pages later for vehicles, customers, and orders.</li>
                <li>Replace sample counts with data from PostgreSQL.</li>
            </ul>
        </div>
    </div>
@endsection