<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;

class DashboardController extends Controller
{
    public function index() {
        $totalSales = Sale::sum('total_amount');
        $inactiveCustomers = Customer::inactive(90)->get();
        $employees = User::where('role', 'employee')->get();
        $products = Product::with('inventories')->get();

        return view('dashboard', compact('totalSales', 'inactiveCustomers', 'employees', 'products'));
    }
}
