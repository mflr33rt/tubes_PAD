<?php

namespace App\Http\Controllers;

use App\Models\Sorting;
use App\Models\WasteCollection;
use App\Services\WasteMetrics;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $metrics = new WasteMetrics(now()->subDays(29), now());

        return view('dashboard', [
            'metrics' => $metrics,
            'points' => $metrics->points(),
            'recentCollections' => WasteCollection::with(['source', 'collectionPoint', 'category'])
                ->latest('collected_at')->limit(6)->get(),
            'residualThreshold' => Sorting::RESIDUAL_ALERT_THRESHOLD,
        ]);
    }
}
