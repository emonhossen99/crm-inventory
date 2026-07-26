<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales, Inventory & CRM ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <div class="max-w-7xl mx-auto p-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">ERP System Dashboard</h1>
            <span class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold">Total Revenue: ${{ number_format($totalSales, 2) }}</span>
        </div>

        <!-- Alert Notifications -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- 1. Process New Sale -->
            <div class="bg-white p-6 rounded-xl shadow-md border">
                <h2 class="text-xl font-bold mb-4 text-gray-700">🛒 Process New Sale</h2>
                <form action="{{ route('sales.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-600">Select Customer</label>
                        <select name="customer_id" class="w-full border rounded-lg p-2.5 mt-1" required>
                            @foreach(\App\Models\Customer::all() as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }} (Last Purchase: {{ $customer->last_purchase_at ? $customer->last_purchase_at->diffForHumans() : 'Never' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Branch</label>
                            <select name="branch_id" class="w-full border rounded-lg p-2.5 mt-1" required>
                                @foreach(\App\Models\Branch::all() as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Sold By (Staff)</label>
                            <select name="user_id" class="w-full border rounded-lg p-2.5 mt-1" required>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Product</label>
                            <select name="product_id" class="w-full border rounded-lg p-2.5 mt-1" required>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} (${{ $product->price }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Quantity</label>
                            <input type="number" name="quantity" min="1" value="1" class="w-full border rounded-lg p-2.5 mt-1" required>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-lg transition">
                        Complete Sale & Auto Deduct Stock
                    </button>
                </form>
            </div>

            <!-- 2. Staff KPI Tracker -->
            <div class="bg-white p-6 rounded-xl shadow-md border">
                <h2 class="text-xl font-bold mb-4 text-gray-700">🏆 Employee KPI Leaderboard</h2>
                <div class="space-y-3">
                    @foreach($employees as $employee)
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg border">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $employee->name }}</p>
                                <p class="text-xs text-gray-500">{{ $employee->email }}</p>
                            </div>
                            <span class="bg-indigo-100 text-indigo-800 text-sm font-bold px-3 py-1 rounded-full">
                                {{ $employee->kpi_score }} KPI Pts
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- 3. CRM Lost Customers Management -->
        <div class="bg-white p-6 rounded-xl shadow-md border mb-8">
            <h2 class="text-xl font-bold mb-2 text-red-600">🚨 Inactive / Lost Customers (> 90 Days)</h2>
            <p class="text-sm text-gray-500 mb-4">Assign employees to re-engage inactive customers and boost employee KPI score upon conversion.</p>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50 text-gray-600 text-sm">
                            <th class="p-3">Customer</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Last Purchase</th>
                            <th class="p-3">Assigned Staff</th>
                            <th class="p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inactiveCustomers as $customer)
                            <tr class="border-b text-sm hover:bg-gray-50">
                                <td class="p-3 font-semibold">{{ $customer->name }}</td>
                                <td class="p-3">{{ $customer->email }}</td>
                                <td class="p-3 text-red-500">
                                    {{ $customer->last_purchase_at ? $customer->last_purchase_at->format('Y-m-d') : 'No Purchase Yet' }}
                                </td>
                                <td class="p-3">
                                    <span class="bg-gray-200 px-2 py-1 rounded text-xs font-semibold">
                                        {{ $customer->assignedEmployee->name ?? 'Unassigned' }}
                                    </span>
                                </td>
                                <td class="p-3">
                                    <form action="{{ route('customers.assign', $customer->id) }}" method="POST" class="flex gap-2">
                                        @csrf
                                        <select name="user_id" class="border rounded p-1 text-xs">
                                            @foreach($employees as $emp)
                                                <option value="{{ $emp->id }}" {{ $customer->assigned_user_id == $emp->id ? 'selected' : '' }}>
                                                    {{ $emp->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="bg-blue-600 text-white px-2 py-1 rounded text-xs">Assign</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-3 text-center text-gray-400">No inactive customers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
