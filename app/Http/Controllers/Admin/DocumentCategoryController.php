<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentCategory;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DocumentCategoryController extends Controller
{
    public function index(): View
    {
        $categories = DocumentCategory::query()
            ->withCount('documents')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.document-categories.index', compact('categories'));
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug($data['name']);
        if (DocumentCategory::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $category = DocumentCategory::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $audit->log('document_category.created', $category, null, ['name' => $category->name]);

        return back()->with('status', 'Document category created.');
    }

    public function update(Request $request, DocumentCategory $documentCategory, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $documentCategory->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        $audit->log('document_category.updated', $documentCategory);

        return back()->with('status', 'Category updated.');
    }

    public function destroy(DocumentCategory $documentCategory, AuditLogger $audit): RedirectResponse
    {
        if ($documentCategory->documents()->exists()) {
            return back()->with('error', 'Cannot delete a category that still contains documents. Reassign or remove documents first.');
        }

        $documentCategory->delete();
        $audit->log('document_category.deleted', $documentCategory);

        return back()->with('status', 'Category deleted.');
    }
}
