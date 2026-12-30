<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $dashboard = Dashboard::homepage();
        $navigationPages = $dashboard->navigationPages();

        return view('dashboard.index', [
            'dashboard' => $dashboard,
            'people' => [...$dashboard->commissioners, $dashboard->secretariat],
            'navigationGroups' => collect($navigationPages)->groupBy('category'),
            'currentPageTitle' => 'Beranda',
        ]);
    }

    public function show(string $slug): View
    {
        $dashboard = Dashboard::homepage();
        $page = $dashboard->findPage($slug);

        abort_unless($page, 404);

        $navigationPages = $dashboard->navigationPages();

        return view('dashboard.page', [
            'dashboard' => $dashboard,
            'page' => $page,
            'navigationGroups' => collect($navigationPages)->groupBy('category'),
            'currentPageTitle' => $page['name'],
        ]);
    }
}
