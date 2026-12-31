<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Mda;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('public.pages.about');
    }

    public function contact(): View
    {
        $mdas = Mda::active()->orderBy('name')->get();

        return view('public.pages.contact', compact('mdas'));
    }

    public function privacy(): View
    {
        return view('public.pages.privacy');
    }

    public function accessibility(): View
    {
        return view('public.pages.accessibility');
    }
}
