<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\NewsPost;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->input('type');

        $posts = NewsPost::published()
            ->with(['mda', 'relatedService'])
            ->when($type, fn ($q) => $q->where('type', $type))
            ->paginate(10)
            ->withQueryString();

        return view('public.news.index', compact('posts', 'type'));
    }

    public function show(string $slug): View
    {
        $post = NewsPost::published()
            ->where('slug', $slug)
            ->with(['mda', 'relatedService'])
            ->firstOrFail();

        return view('public.news.show', compact('post'));
    }
}
