<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-slate-900 text-white p-6 hidden md:block">
            <h1 class="text-2xl font-bold mb-8">The Classic Club</h1>

            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}" class="block rounded px-4 py-2 hover:bg-slate-700 @if(request()->routeIs('dashboard')) bg-slate-700 @endif">Dashboard</a>
                <a href="{{ route('orders.index') }}" class="block rounded px-4 py-2 hover:bg-slate-700 @if(request()->routeIs('orders.index')) bg-slate-700 @endif">Orders</a>
                <a href="{{ route('vehicles.index') }}" class="block rounded px-4 py-2 hover:bg-slate-700 @if(request()->routeIs('vehicles.index')) bg-slate-700 @endif">Vehicles</a>
                <a href="{{ route('customers.index') }}" class="block rounded px-4 py-2 hover:bg-slate-700 @if(request()->routeIs('customers.index')) bg-slate-700 @endif">Customers</a>
                <a href="{{ route('offices.index') }}" class="block rounded px-4 py-2 hover:bg-slate-700 @if(request()->routeIs('offices.index')) bg-slate-700 @endif">Offices</a>
                <a href="{{ route('employees.index') }}" class="block rounded px-4 py-2 hover:bg-slate-700 @if(request()->routeIs('employees.index')) bg-slate-700 @endif">Employees</a>
                <a href="{{ route('payments.index') }}" class="block rounded px-4 py-2 hover:bg-slate-700 @if(request()->routeIs('payments.index')) bg-slate-700 @endif">Payments</a>
            </nav>
        </aside>

        <div class="flex-1">
            <header class="bg-white shadow px-6 py-4 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-sm text-gray-500">Overview of the vehicle ordering system</p>
                </div>

                @auth
                    <div class="flex items-center gap-4 text-sm text-gray-600">
                        <div>
                            <p class="font-medium text-gray-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">Signed in</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-white hover:bg-slate-700">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-700">
                        Login
                    </a>
                @endauth
            </header>

            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>
    @yield('scripts')
</body>
</html>