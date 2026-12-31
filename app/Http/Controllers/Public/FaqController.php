<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::published()
            ->with(['category', 'relatedService'])
            ->get()
            ->groupBy(fn (Faq $faq) => $faq->category?->name ?? 'General');

        return view('public.faqs.index', compact('faqs'));
    }
}
