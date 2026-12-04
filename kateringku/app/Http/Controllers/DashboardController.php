<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Halaman utama untuk role customer (menyatu dengan Beranda).
     */
    public function customer(Request $request): View
    {
        return view('welcome', HomeController::buildShowcaseData($request->user()));
    }

    /**
     * Dashboard operasional untuk role admin.
     */
    public function admin(): View
    {
        $waitingValidationCount = Order::query()
            ->where('order_status', 'waiting_validation')
            ->count();

        $processedCount = Order::query()
            ->where('order_status', 'processed')
            ->count();

        $activeMenusCount = Menu::query()
            ->where('is_active', true)
            ->count();

        $recentOrders = Order::with(['user', 'orderItems.menu'])
            ->whereIn('order_status', ['waiting_validation', 'processed'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'waitingValidationCount',
            'processedCount',
            'activeMenusCount',
            'recentOrders'
        ));
    }

    /**
     * Dashboard ringkasan bisnis keseluruhan untuk role owner.
     */
    public function owner(): View
    {
        $totalOmzet = (float) Order::query()
            ->where('order_status', 'completed')
            ->sum('total_price');

        $completedOrdersCount = Order::query()
            ->where('order_status', 'completed')
            ->count();

        $totalMenusCount = Menu::query()->count();

        $totalCustomersCount = User::role('customer')->count();

        return view('owner.dashboard', compact(
            'totalOmzet',
            'completedOrdersCount',
            'totalMenusCount',
            'totalCustomersCount'
        ));
    }
}
