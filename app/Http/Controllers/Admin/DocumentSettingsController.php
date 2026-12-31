<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use App\Services\DocumentSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentSettingsController extends Controller
{
    public function index(DocumentSettingsService $settings): View
    {
        return view('admin.document-settings.index', [
            'settings' => $settings->all(),
        ]);
    }

    public function update(Request $request, DocumentSettingsService $settings, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'max_file_size_kb' => ['required', 'integer', 'min:512', 'max:51200'],
            'allowed_formats' => ['required', 'string', 'max:255'],
            'default_sort' => ['required', 'in:newest,oldest,title,most_downloaded'],
            'show_upload_datetime' => ['nullable', 'boolean'],
            'show_download_count' => ['nullable', 'boolean'],
            'enable_pdf_preview' => ['nullable', 'boolean'],
            'default_status' => ['required', 'in:draft,pending_review,published'],
        ]);

        $settings->update($data, $request->user()->id);
        $audit->log('document_settings.updated', null, null, $data);

        return back()->with('status', 'Document Library settings saved.');
    }
}
