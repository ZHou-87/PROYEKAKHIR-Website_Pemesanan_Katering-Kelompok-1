<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda utama untuk Guest dan Customer.
     * Admin & Owner langsung diarahkan ke dashboard masing-masing.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()?->hasRole('owner')) {
            return redirect('/owner/dashboard');
        }

        if ($request->user()?->hasRole('admin')) {
            return redirect('/admin/dashboard');
        }

        return view('welcome', self::buildShowcaseData($request->user()));
    }

    /**
     * Data etalase menu aktif dan ringkasan pesanan aktif milik customer.
     *
     * @return array<string, mixed>
     */
    public static function buildShowcaseData(?User $user): array
    {
        $activeMenus = Menu::query()
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $makananMenus = $activeMenus->where('category', 'makanan')->values();
        $minumanMenus = $activeMenus->where('category', 'minuman')->values();

        $activeOrdersCount = 0;
        $latestActiveOrder = null;

        if ($user && $user->hasRole('customer')) {
            $activeStatuses = ['pending', 'waiting_validation', 'processed'];
            $activeOrdersCount = Order::query()
                ->where('user_id', $user->id)
                ->whereIn('order_status', $activeStatuses)
                ->count();

            if ($activeOrdersCount > 0) {
                $latestActiveOrder = Order::query()
                    ->where('user_id', $user->id)
                    ->whereIn('order_status', $activeStatuses)
                    ->latest()
                    ->first();
            }
        }

        return compact('makananMenus', 'minumanMenus', 'activeOrdersCount', 'latestActiveOrder');
    }
}
