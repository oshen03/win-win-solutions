<?php

namespace App\Http\Controllers;

use App\Exports\ProjectFeasibilityExport;
use App\Models\BrokerageLead;
use App\Models\BrokerageProperty;
use App\Models\Project;
use App\Models\PropertyAd;
use App\Services\ProjectFinancialCalculator;
use App\Services\ProjectPdfReportService;
use Illuminate\Http\Request;

class PublicPortalController extends Controller
{
    /**
     * Corporate Homepage with real-time portfolio stats & featured listings.
     */
    public function index()
    {
        $propertyAds = PropertyAd::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        $featuredProperties = BrokerageProperty::where('status', 'Published')
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();

        $activeProjects = Project::whereIn('status', ['Approved', 'Selling', 'In Development'])
            ->latest()
            ->take(3)
            ->get();

        $totalPerches = Project::sum('total_perches');
        $totalProjectValue = Project::sum('total_projected_sales');
        $activeListingsCount = BrokerageProperty::where('status', 'Published')->count();

        return view('portal.index', compact(
            'propertyAds',
            'featuredProperties',
            'activeProjects',
            'totalPerches',
            'totalProjectValue',
            'activeListingsCount'
        ));
    }

    /**
     * Real Estate Brokering Listings Catalog with filtering.
     */
    public function properties(Request $request)
    {
        $query = BrokerageProperty::where('status', 'Published');

        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }

        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        if ($request->filled('price_range')) {
            switch ($request->price_range) {
                case 'under_20m':
                    $query->where('asking_price', '<', 20000000);
                    break;
                case '20m_50m':
                    $query->whereBetween('asking_price', [20000000, 50000000]);
                    break;
                case 'above_50m':
                    $query->where('asking_price', '>', 50000000);
                    break;
            }
        }

        $properties = $query->latest()->paginate(9)->withQueryString();

        return view('portal.properties', compact('properties'));
    }

    /**
     * Property Single Detail View.
     */
    public function propertyDetail($slug)
    {
        $property = BrokerageProperty::where('slug', $slug)->firstOrFail();
        $relatedProperties = BrokerageProperty::where('district', $property->district)
            ->where('id', '!=', $property->id)
            ->where('status', 'Published')
            ->take(3)
            ->get();

        return view('portal.property-detail', compact('property', 'relatedProperties'));
    }

    /**
     * Land Development Projects Showcase.
     */
    public function projects()
    {
        $projects = Project::whereIn('status', ['Approved', 'Selling', 'In Development', 'Completed'])
            ->with(['reservations', 'lots'])
            ->latest()
            ->get();

        return view('portal.projects', compact('projects'));
    }

    /**
     * Project Detail View with lot availability.
     */
    public function projectDetail($code)
    {
        $project = Project::where('code', $code)->with(['reservations', 'lots', 'valuableItems'])->firstOrFail();

        return view('portal.project-detail', compact('project'));
    }

    /**
     * Handle Customer / Buyer Lead Inquiry submission from the website.
     */
    public function submitInquiry(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:50',
            'customer_email' => 'nullable|email|max:255',
            'property_id' => 'nullable|exists:brokerage_properties,id',
            'budget' => 'nullable|numeric',
            'notes' => 'nullable|string|max:1000',
        ]);

        BrokerageLead::create([
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'] ?? null,
            'property_id' => $validated['property_id'] ?? null,
            'budget_max' => $validated['budget'] ?? null,
            'stage' => 'New',
            'inquiry_date' => now(),
            'notes' => $validated['notes'] ?? 'Web Portal inquiry form submission.',
        ]);

        return back()->with('success', 'Thank you! Your inquiry has been submitted. A Win Win Solutions property executive will contact you shortly.');
    }

    /**
     * Download Project Executive Summary PDF.
     */
    public function downloadPdf(Project $project)
    {
        ProjectFinancialCalculator::calculateCumulativeAndPerPerch($project);
        return ProjectPdfReportService::download($project);
    }

    /**
     * Download Project Feasibility Excel.
     */
    public function downloadExcel(Project $project)
    {
        ProjectFinancialCalculator::calculateCumulativeAndPerPerch($project);
        $export = new ProjectFeasibilityExport($project);
        $filePath = $export->exportToTempFile();

        return response()->download($filePath, 'WinWin_Feasibility_' . $project->code . '.xlsx');
    }
}
