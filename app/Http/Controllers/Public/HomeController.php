<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\NewsPost;
use App\Models\ServiceCategory;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = ServiceCategory::active()
            ->withCount(['services' => fn ($q) => $q->published()])
            ->get();

        $latestNotices = NewsPost::published()
            ->with('mda')
            ->limit(4)
            ->get();

        $featuredDocuments = Document::published()
            ->with(['category', 'mda'])
            ->orderByDesc('publication_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('public.home', compact('categories', 'latestNotices', 'featuredDocuments'));
    }
}
