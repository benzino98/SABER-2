<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Mda;
use App\Models\NewsPost;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $posts = NewsPost::query()->with('mda')->orderByDesc('updated_at')->paginate(15);

        return view('admin.news.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.news.form', [
            'post' => new NewsPost(),
            'mdas' => Mda::active()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:1000'],
            'body' => ['required', 'string'],
            'type' => ['required', 'in:news,notice,fee_change'],
            'mda_id' => ['nullable', 'exists:mdas,id'],
            'effective_from' => ['nullable', 'date'],
        ]);

        $slug = Str::slug($data['title']).'-'.Str::lower(Str::random(4));
        $canPublish = $request->user()->hasPermission('cms.publish') && $request->boolean('publish_now');

        $post = NewsPost::create(array_merge($data, [
            'slug' => $slug,
            'status' => $canPublish ? ContentStatus::Published->value : ContentStatus::Draft->value,
            'published_at' => $canPublish ? now() : null,
            'owner_user_id' => $request->user()->id,
            'approved_by' => $canPublish ? $request->user()->id : null,
        ]));

        $audit->log('news.created', $post);

        return redirect()->route('admin.news.index')->with('status', 'Notice saved.');
    }
}
