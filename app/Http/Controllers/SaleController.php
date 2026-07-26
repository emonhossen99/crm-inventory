<?php

namespace App\Http\Controllers;

use App\Mail\InvoiceMail;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class SaleController extends Controller {
    public function store(Request $request) {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'branch_id'   => 'required|exists:branches,id',
            'product_id'  => 'required|exists:products,id',
            'quantity'    => 'required|integer|min:1',
            'user_id'     => 'required|exists:users,id',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $product = Product::findOrFail($request->product_id);

                // Stock Lock & Check
                $inventory = Inventory::where('branch_id', $request->branch_id)
                    ->where('product_id', $product->id)
                    ->lockForUpdate()
                    ->first();

                if (!$inventory || $inventory->stock_quantity < $request->quantity) {
                    throw new \Exception("Stock error: Insufficient stock for this product at selected branch!");
                }

                // 1. Deduct Stock
                $inventory->decrement('stock_quantity', $request->quantity);

                // 2. Create Sale
                $subtotal = $product->price * $request->quantity;
                $sale = Sale::create([
                    'customer_id' => $request->customer_id,
                    'user_id' => $request->user_id,
                    'branch_id' => $request->branch_id,
                    'total_amount' => $subtotal,
                ]);

                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $request->quantity,
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                // 3. CRM & KPI Logic
                $customer = Customer::findOrFail($request->customer_id);
                $isInactive = $customer->last_purchase_at === null || $customer->last_purchase_at < now()->subDays(90);

                if ($isInactive && $customer->assigned_user_id) {
                    User::where('id', $customer->assigned_user_id)->increment('kpi_score', 10);
                }

                // 4. Update customer last purchase
                $customer->update(['last_purchase_at' => now()]);
                Mail::to($customer->email)->send(new InvoiceMail($sale));
            });

            return redirect()->back()->with('success', 'Sale recorded successfully & Email Invoice sent via Mailtrap!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
