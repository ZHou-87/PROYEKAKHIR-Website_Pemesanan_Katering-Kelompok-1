<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        // BFLA Guard: admin dan owner tidak boleh mengakses halaman katalog
        abort_if(
            $request->user()?->hasAnyRole(['admin', 'owner']),
            403,
            'Halaman katalog hanya untuk pengunjung dan customer.'
        );

        $category = $request->query('category');
        $search = trim((string) $request->query('search', ''));

        $allowedSorts = ['name', 'price', 'min_order', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true)
            ? $request->query('sort')
            : 'name';
        $direction = $request->query('direction') === 'desc' ? 'desc' : 'asc';

        $menus = Menu::query()
            ->where('is_active', true)
            ->when(
                in_array($category, ['makanan', 'minuman'], true),
                fn ($query) => $query->where('category', $category)
            )
            ->when(
                $search !== '',
                function ($query) use ($search) {
                    $keyword = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);

                    return $query->where(fn ($q) => $q->where('name', 'ILIKE', $keyword . '%')
                        ->orWhere('name', 'ILIKE', '% ' . $keyword . '%'));
                }
            )
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('catalog.index', compact('menus', 'category', 'search', 'sort', 'direction'));
    }

    /**
     * Redirect ke halaman buat pesanan (hanya customer — dijaga di route middleware).
     */
    public function order(Menu $menu): RedirectResponse
    {
        return redirect()->to('/customer/orders/create?menu_id=' . $menu->id);
    }
}
