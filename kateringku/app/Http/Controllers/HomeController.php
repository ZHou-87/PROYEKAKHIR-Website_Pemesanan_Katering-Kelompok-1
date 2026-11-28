<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda publik dengan daftar menu aktif.
     * Admin & Owner DILARANG mengakses beranda — langsung diarahkan ke dashboard masing-masing.
     */
    public function index(Request $request): View|RedirectResponse
    {
        // BFLA Guard: admin dan owner tidak boleh melihat halaman publik/customer
        if ($request->user()?->hasRole('owner')) {
            return redirect('/owner/dashboard');
        }

        if ($request->user()?->hasRole('admin')) {
            return redirect('/admin/dashboard');
        }

        $activeMenus = Menu::query()
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $makananMenus = $activeMenus->where('category', 'makanan')->values();
        $minumanMenus = $activeMenus->where('category', 'minuman')->values();

        return view('welcome', compact('makananMenus', 'minumanMenus'));
    }
}
