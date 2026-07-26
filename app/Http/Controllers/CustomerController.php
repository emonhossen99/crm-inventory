<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function assignEmployee(Request $request, Customer $customer)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);
        $customer->update([
            'assigned_user_id' => $request->user_id
        ]);
        return redirect()->back()->with('success', 'Employee assigned successfully!');
    }
}
