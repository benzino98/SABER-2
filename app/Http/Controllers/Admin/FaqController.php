<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\ServiceCategory;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::query()->with('category')->orderBy('sort_order')->paginate(20);

        return view('admin.faqs.index', compact('faqs'));
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:2000'],
            'service_category_id' => ['nullable', 'exists:service_categories,id'],
        ]);

        $faq = Faq::create(array_merge($data, [
            'status' => $request->user()->hasPermission('cms.publish')
                ? ContentStatus::Published->value
                : ContentStatus::Draft->value,
        ]));

        $audit->log('faq.created', $faq);

        return back()->with('status', 'FAQ added.');
    }
}
