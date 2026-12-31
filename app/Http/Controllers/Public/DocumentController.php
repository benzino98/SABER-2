<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\DocumentDownloadLog;
use App\Models\Mda;
use App\Services\DocumentSettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function index(Request $request, DocumentSettingsService $settings): View
    {
        $config = $settings->all();
        $query = trim((string) $request->input('q', ''));
        $categorySlug = $request->input('category');
        $mdaId = $request->input('mda');
        $type = $request->input('type');
        $year = $request->input('year');
        $sort = $request->input('sort', $config['default_sort']);

        $documentsQuery = Document::published()
            ->with(['category', 'mda', 'tags'])
            ->when($query !== '', function ($q) use ($query) {
                $like = '%'.$query.'%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('title', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhere('reference_number', 'like', $like)
                        ->orWhere('author_institution', 'like', $like)
                        ->orWhere('original_filename', 'like', $like)
                        ->orWhereHas('tags', fn ($t) => $t->where('name', 'like', $like));
                });
            })
            ->when($categorySlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->when($mdaId, fn ($q) => $q->where('mda_id', $mdaId))
            ->when($type, fn ($q) => $q->where('document_type', $type))
            ->when($year, fn ($q) => $q->whereYear('publication_date', $year));

        match ($sort) {
            'oldest' => $documentsQuery->orderBy('publication_date')->orderBy('id'),
            'title' => $documentsQuery->orderBy('title'),
            'most_downloaded' => $documentsQuery->orderByDesc('download_count')->orderByDesc('publication_date'),
            default => $documentsQuery->orderByDesc('publication_date')->orderByDesc('id'),
        };

        $documents = $documentsQuery->paginate(15)->withQueryString();

        $totalPublished = Document::published()->count();

        $documentTypes = Document::published()
            ->distinct()
            ->orderBy('document_type')
            ->pluck('document_type');

        $years = Document::published()
            ->pluck('publication_date')
            ->filter()
            ->map(fn ($date) => $date->format('Y'))
            ->unique()
            ->sortDesc()
            ->values();

        $sidebarPayloads = $documents->getCollection()
            ->mapWithKeys(fn (Document $doc) => [$doc->id => $doc->toSidebarArray()])
            ->all();

        return view('public.documents.index', [
            'documents' => $documents,
            'totalPublished' => $totalPublished,
            'categories' => DocumentCategory::active()->get(),
            'mdas' => Mda::active()->orderBy('name')->get(),
            'documentTypes' => $documentTypes,
            'years' => $years,
            'settings' => $config,
            'sidebarPayloads' => $sidebarPayloads,
            'searchQuery' => $query,
            'currentSort' => $sort,
        ]);
    }

    public function show(string $slug, DocumentSettingsService $settings): View
    {
        $document = Document::where('slug', $slug)
            ->with(['category', 'mda', 'tags'])
            ->firstOrFail();

        $this->authorize('view', $document);

        return view('public.documents.show', [
            'document' => $document,
            'settings' => $settings->all(),
        ]);
    }

    public function preview(string $slug, DocumentSettingsService $settings): BinaryFileResponse
    {
        $document = Document::where('slug', $slug)->firstOrFail();
        $this->authorize('view', $document);

        abort_if(! $settings->all()['enable_pdf_preview'], 403, 'PDF preview is currently disabled.');
        abort_if(! $document->isPdf() || ! Storage::disk($document->disk)->exists($document->file_path), 404);

        return response()->file(Storage::disk($document->disk)->path($document->file_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$document->original_filename.'"',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    public function download(Request $request, string $slug): StreamedResponse
    {
        $document = Document::where('slug', $slug)->firstOrFail();
        $this->authorize('view', $document);

        abort_if(! Storage::disk($document->disk)->exists($document->file_path), 404, 'File not found.');

        $document->increment('download_count');

        DocumentDownloadLog::create([
            'document_id' => $document->id,
            'user_id' => $request->user()?->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        return Storage::disk($document->disk)->download($document->file_path, $document->original_filename);
    }
}
