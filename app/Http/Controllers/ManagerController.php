<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManagerController extends Controller
{
public function index()
{
    return view('manager.index', [

        // Doanh thu
        'today' => DB::table('orders')
            ->whereDate('created_at', today())
            ->sum('total'),

        'month' => DB::table('orders')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total'),

        'totalRevenue' => DB::table('orders')
            ->sum('total'),

        // So luong hoa don
        'totalOrders' => DB::table('orders')
            ->count(),

        'todayOrders' => DB::table('orders')
            ->whereDate('created_at', today())
            ->count(),

        'monthOrders' => DB::table('orders')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count(),

        // 10 hoa don gan nhat
        'orders' => DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.name as user_name')
            ->orderByDesc('orders.created_at')
            ->limit(10)
            ->get(),
    ]);
}
}