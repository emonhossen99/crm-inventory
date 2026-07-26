<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Branches
        $b1 = Branch::create([
            'name'    => 'Main Branch',
            'address' => 'Dhaka Downtown'
        ]);

        $b2 = Branch::create([
            'name'    => 'Westside Branch',
            'address' => 'Chittagong City'
        ]);

        // Staff & Employees
        $emp1 = User::create([
            'name'      => 'John Doe',
            'email'     => 'john@example.com',
            'password'  => Hash::make('password'),
            'role'      => 'employee',
            'kpi_score' => 0
        ]);

        $emp2 = User::create([
            'name'      => 'Sarah Smith',
            'email'     => 'sarah@example.com',
            'password'  => Hash::make('password'),
            'role'      => 'employee',
            'kpi_score' => 0
        ]);

        // Products
        $p1 = Product::create([
            'sku' => 'LAP-001',
            'name' => 'Pro Laptop',
            'price' => 1200.00
        ]);

        $p2 = Product::create([
            'sku' => 'MOU-002',
            'name' => 'Wireless Mouse',
            'price' => 25.50
        ]);

        // Inventory Stock per branch
        Inventory::create([
            'branch_id' => $b1->id,
            'product_id' => $p1->id,
            'stock_quantity' => 10
        ]);

        Inventory::create([
            'branch_id' => $b1->id,
            'product_id' => $p2->id,
            'stock_quantity' => 50
        ]);

        Inventory::create([
            'branch_id' => $b2->id,
            'product_id' => $p1->id,
            'stock_quantity' => 5
        ]);

        // Customers
        Customer::create([
            'name'             => 'Active Alice',
            'email'            => 'alice@example.com',
            'last_purchase_at' => now()->subDays(10),
        ]);

        Customer::create([
            'name'             => 'Lost Bob (Inactive)',
            'email'            => 'bob@example.com',
            'last_purchase_at' => now()->subDays(120),
            'assigned_user_id' => $emp1->id,
        ]);
    }
}
