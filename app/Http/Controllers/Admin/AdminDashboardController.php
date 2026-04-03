<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{


public function index()
{
    $totalUser = User::count();
    $totalOrder = Order::count();
    $totalPendapatan = Order::where('status', 'completed')->sum('total');

    // chart (per hari)
    $orders = Order::selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
        ->groupBy('tanggal')
        ->get();

    return view('admin.dashboard', compact(
        'totalUser',
        'totalOrder',
        'totalPendapatan',
        'orders'
    ));
}
}