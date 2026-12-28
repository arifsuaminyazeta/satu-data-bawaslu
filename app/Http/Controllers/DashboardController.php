<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $dashboard = Dashboard::homepage();

        return view('dashboard.index', [
            'dashboard' => $dashboard,
            'people' => [...$dashboard->commissioners, $dashboard->secretariat],
            'navigationPages' => $dashboard->navigationPages(),
            'currentPageTitle' => 'Beranda',
            'currentPageNumber' => 1,
        ]);
    }

    public function show(string $slug): View
    {
        $dashboard = Dashboard::homepage();
        $page = $dashboard->findPage($slug);

        abort_unless($page, 404);

        return view('dashboard.page', [
            'dashboard' => $dashboard,
            'page' => $page,
            'navigationPages' => $dashboard->navigationPages(),
            'currentPageTitle' => $page['name'],
            'currentPageNumber' => $page['pageNumber'],
        ]);
    }
}
