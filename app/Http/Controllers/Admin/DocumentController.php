<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DocumentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\UpdateDocumentRequest;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Mda;
use App\Services\AuditLogger;
use App\Services\DocumentFileService;
use App\Services\DocumentSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Document::class);

        $documents = Document::query()
            ->with(['category', 'mda', 'uploader'])
            ->when($request->input('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->input('category_id'), fn ($q, $c) => $q->where('category_id', $c))
            ->when($request->input('q'), function ($q, $term) {
                $like = '%'.trim($term).'%';
                $q->where(fn ($sub) => $sub->where('title', 'like', $like)->orWhere('reference_number', 'like', $like));
            })
            ->orderByDesc('updated_at')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'total' => Document::count(),
            'published' => Document::where('status', DocumentStatus::Published->value)->count(),
            'draft' => Document::where('status', DocumentStatus::Draft->value)->count(),
            'archived' => Document::where('status', DocumentStatus::Archived->value)->count(),
            'pending_review' => Document::where('status', DocumentStatus::PendingReview->value)->count(),
        ];

        return view('admin.documents.index', [
            'documents' => $documents,
            'counts' => $counts,
            'categories' => DocumentCategory::orderBy('sort_order')->get(),
            'statuses' => DocumentStatus::cases(),
        ]);
    }

    public function create(DocumentSettingsService $settings): View
    {
        $this->authorize('create', Document::class);

        return view('admin.documents.create', [
            'categories' => DocumentCategory::active()->get(),
            'mdas' => Mda::active()->orderBy('name')->get(),
            'settings' => $settings->all(),
        ]);
    }

    public function store(StoreDocumentRequest $request, DocumentFileService $files, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('create', Document::class);

        $data = $request->validated();
        $requestedStatus = $data['status'];
        if ($requestedStatus === DocumentStatus::Published->value && ! $request->user()->hasPermission('documents.publish')) {
            $requestedStatus = DocumentStatus::PendingReview->value;
        }

        $uploadedFiles = $request->hasFile('files')
            ? $request->file('files')
            : ($request->hasFile('file') ? [$request->file('file')] : []);

        $createdDocuments = DB::transaction(function () use ($request, $data, $requestedStatus, $uploadedFiles, $files, $audit) {
            $now = now();
            $tz = config('portal.display_timezone', 'Africa/Lagos');
            $isBatch = count($uploadedFiles) > 1;
            $baseTitle = trim((string) ($data['title'] ?? ''));
            $created = [];

            foreach ($uploadedFiles as $uploadedFile) {
                $fileMeta = $files->storeUploadedFile($uploadedFile);
                $rawName = pathinfo($fileMeta['original_filename'], PATHINFO_FILENAME);

                if (! $isBatch && $baseTitle !== '') {
                    $title = $baseTitle;
                } elseif ($baseTitle !== '') {
                    $title = $baseTitle.' — '.$rawName;
                } else {
                    $title = Str::headline($rawName);
                }

                $slug = Str::slug($title);
                if (Document::withTrashed()->where('slug', $slug)->exists()) {
                    $slug .= '-'.Str::lower(Str::random(5));
                }

                $document = Document::create([
                    'title' => $title,
                    'slug' => $slug,
                    'description' => $data['description'],
                    'category_id' => $data['category_id'],
                    'mda_id' => $data['mda_id'] ?? null,
                    'document_type' => $data['document_type'] ?? 'Publication',
                    'original_filename' => $fileMeta['original_filename'],
                    'stored_filename' => $fileMeta['stored_filename'],
                    'file_path' => $fileMeta['file_path'],
                    'disk' => $fileMeta['disk'],
                    'mime_type' => $fileMeta['mime_type'],
                    'file_size' => $fileMeta['file_size'],
                    'checksum' => $fileMeta['checksum'],
                    'reference_number' => $data['reference_number'] ?? null,
                    'version_number' => $data['version_number'] ?? '1.0',
                    'language' => $data['language'] ?? 'English',
                    'author_institution' => $data['author_institution'] ?? null,
                    'publication_date' => $data['publication_date'] ?? null,
                    'display_upload_date' => $data['display_upload_date'] ?? $now->copy()->timezone($tz)->toDateString(),
                    'display_upload_time' => $data['display_upload_time'] ?? $now->copy()->timezone($tz)->format('H:i'),
                    'uploaded_at' => $now,
                    'uploaded_by' => $request->user()->id,
                    'status' => $requestedStatus,
                ]);

                $files->recordVersion($document, $fileMeta, $request->user()->id, 'Initial upload');
                $files->syncTags($document, $data['keywords'] ?? null);
                $audit->log('document.uploaded', $document, null, ['title' => $document->title, 'status' => $requestedStatus]);

                $created[] = $document;
            }

            return $created;
        });

        if (count($createdDocuments) > 1) {
            return redirect()
                ->route('admin.documents.index')
                ->with('status', count($createdDocuments).' documents uploaded successfully.');
        }

        return redirect()->route('admin.documents.edit', $createdDocuments[0])->with('status', 'Document uploaded successfully.');
    }

    public function edit(Document $document, DocumentSettingsService $settings): View
    {
        $this->authorize('update', $document);
        $document->load(['tags', 'versions.uploader', 'category', 'mda']);

        return view('admin.documents.edit', [
            'document' => $document,
            'categories' => DocumentCategory::orderBy('sort_order')->get(),
            'mdas' => Mda::active()->orderBy('name')->get(),
            'settings' => $settings->all(),
            'keywordsString' => $document->tags->pluck('name')->implode(', '),
        ]);
    }

    public function update(UpdateDocumentRequest $request, Document $document, DocumentFileService $files, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('update', $document);

        $data = $request->validated();
        $before = [
            'title' => $document->title,
            'publication_date' => $document->publication_date?->toDateString(),
            'display_upload_date' => $document->display_upload_date?->toDateString(),
            'display_upload_time' => $document->display_upload_time,
        ];

        $document->update([
            'title' => $data['title'],
            'category_id' => $data['category_id'],
            'description' => $data['description'],
            'mda_id' => $data['mda_id'] ?? null,
            'document_type' => $data['document_type'] ?? $document->document_type,
            'reference_number' => $data['reference_number'] ?? null,
            'publication_date' => $data['publication_date'] ?? null,
            'display_upload_date' => $data['display_upload_date'] ?? null,
            'display_upload_time' => $data['display_upload_time'] ?? null,
            'version_number' => $data['version_number'] ?? $document->version_number,
            'language' => $data['language'] ?? $document->language,
            'author_institution' => $data['author_institution'] ?? null,
        ]);

        $files->syncTags($document, $data['keywords'] ?? '');

        $audit->log('document.metadata_updated', $document, $before, [
            'title' => $document->title,
            'publication_date' => $document->publication_date?->toDateString(),
            'display_upload_date' => $document->display_upload_date?->toDateString(),
            'display_upload_time' => $document->display_upload_time,
        ]);

        return back()->with('status', 'Document metadata updated.');
    }

    public function replaceFile(Request $request, Document $document, DocumentSettingsService $settings, DocumentFileService $files, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('replace', $document);

        $config = $settings->all();
        $maxKb = $config['max_file_size_kb'];
        $mimes = implode(',', $settings->allowedExtensions());

        $data = $request->validate([
            'file' => ['required', 'file', "max:{$maxKb}", "mimes:{$mimes}"],
            'version_number' => ['required', 'string', 'max:32'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $document, $data, $files, $audit) {
            $oldFile = $document->original_filename;
            $fileMeta = $files->storeUploadedFile($request->file('file'));

            $document->update([
                'original_filename' => $fileMeta['original_filename'],
                'stored_filename' => $fileMeta['stored_filename'],
                'file_path' => $fileMeta['file_path'],
                'disk' => $fileMeta['disk'],
                'mime_type' => $fileMeta['mime_type'],
                'file_size' => $fileMeta['file_size'],
                'checksum' => $fileMeta['checksum'],
                'version_number' => $data['version_number'],
            ]);

            $files->recordVersion($document, $fileMeta, $request->user()->id, $data['notes'] ?? 'File replaced');
            $audit->log('document.file_replaced', $document, ['file' => $oldFile], ['file' => $fileMeta['original_filename'], 'version' => $data['version_number']]);
        });

        return back()->with('status', 'Document file replaced and previous version retained in history.');
    }

    public function publish(Document $document, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('publish', $document);
        $document->update([
            'status' => DocumentStatus::Published->value,
            'publication_date' => $document->publication_date ?? now()->toDateString(),
        ]);
        $audit->log('document.published', $document);

        return back()->with('status', 'Document published.');
    }

    public function unpublish(Document $document, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('publish', $document);
        $document->update(['status' => DocumentStatus::Draft->value]);
        $audit->log('document.unpublished', $document);

        return back()->with('status', 'Document moved to Draft.');
    }

    public function archive(Document $document, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('archive', $document);
        $document->update(['status' => DocumentStatus::Archived->value]);
        $audit->log('document.archived', $document);

        return back()->with('status', 'Document archived.');
    }

    public function restore(Document $document, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('archive', $document);
        $document->update(['status' => DocumentStatus::Draft->value]);
        $audit->log('document.restored', $document);

        return back()->with('status', 'Document restored to Draft.');
    }

    public function destroy(Document $document, AuditLogger $audit): RedirectResponse
    {
        $this->authorize('delete', $document);
        $document->delete();
        $audit->log('document.deleted', $document);

        return redirect()->route('admin.documents.index')->with('status', 'Document deleted.');
    }

    public function preview(Document $document): BinaryFileResponse
    {
        $this->authorize('view', $document);
        abort_if(! $document->isPdf() || ! Storage::disk($document->disk)->exists($document->file_path), 404);

        return response()->file(Storage::disk($document->disk)->path($document->file_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$document->original_filename.'"',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }
}
