<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Mda;
use App\Models\SearchLog;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->input('q', ''));
        $categorySlug = $request->input('category');
        $mdaId = $request->input('mda');

        $servicesQuery = Service::published()
            ->with(['category', 'leadMda', 'sla', 'fees'])
            ->when($query !== '', function ($q) use ($query) {
                $like = '%'.$query.'%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('title', 'like', $like)
                        ->orWhere('summary', 'like', $like)
                        ->orWhere('dli_tag', 'like', $like);
                });
            })
            ->when($categorySlug, function ($q) use ($categorySlug) {
                $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug));
            })
            ->when($mdaId, function ($q) use ($mdaId) {
                $q->where('lead_mda_id', $mdaId);
            })
            ->orderBy('title');

        $services = $servicesQuery->paginate(12)->withQueryString();

        if ($query !== '') {
            SearchLog::create([
                'query' => mb_substr($query, 0, 250),
                'filters' => array_filter([
                    'type' => 'services',
                    'category' => $categorySlug,
                    'mda' => $mdaId,
                ]),
                'results_count' => $services->total(),
            ]);
        }

        return view('public.services.index', [
            'services' => $services,
            'categories' => ServiceCategory::active()->get(),
            'mdas' => Mda::active()->orderBy('name')->get(),
            'searchQuery' => $query,
            'selectedCategory' => $categorySlug,
            'selectedMda' => $mdaId,
        ]);
    }

    public function show(string $slug): View
    {
        $service = Service::published()
            ->where('slug', $slug)
            ->with([
                'category',
                'leadMda',
                'supportingMdas',
                'steps',
                'requirements',
                'fees',
                'sla',
                'legalReferences',
                'publications' => fn ($q) => $q->publishedOrSuperseded()->with('currentVersion'),
            ])
            ->firstOrFail();

        $relatedServices = Service::published()
            ->where('service_category_id', $service->service_category_id)
            ->where('id', '!=', $service->id)
            ->limit(4)
            ->get();

        return view('public.services.show', compact('service', 'relatedServices'));
    }
}
