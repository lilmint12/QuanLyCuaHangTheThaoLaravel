<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
class ManagerController extends Controller
{
    //
    public function index()
    {
        return view('manager.index', [
            'today' => Order::whereDate('created_at', today())->sum('total'),
            'month' => Order::whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->sum('total'),
            'orders' => Order::with('user')->latest()->take(10)->get(),
        ]);
    }
}
