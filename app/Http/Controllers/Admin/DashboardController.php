<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Mda;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('admin.dashboard.index', [
            'user' => $user,
            'publishedServicesCount' => Service::published()->count(),
            'publishedDocumentsCount' => Document::published()->count(),
            'operationalMdasCount' => Mda::grmOperational()->count(),
        ]);
    }
}
