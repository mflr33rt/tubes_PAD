<?php

namespace App\Http\Controllers;

use App\Models\CollectionPoint;
use App\Models\Source;
use App\Services\WasteMetrics;
use Illuminate\View\View;

/**
 * Beranda publik (landing page Project III) dengan angka ringkas dari database.
 */
class HomeController extends Controller
{
    public function __invoke(): View
    {
        $metrics = new WasteMetrics(now()->subDays(29), now());
        $categories = $metrics->byCategory();

        return view('home', [
            'metrics' => $metrics,
            'sources' => $metrics->bySource(),
            'sourceCount' => Source::where('active', true)->count(),
            'pointCount' => CollectionPoint::where('active', true)->count(),
            'topMaterial' => $categories->sortByDesc('sold_amount')->first(),
            'busiestPoint' => $metrics->points()->where('active', true)->sortByDesc(fn ($p) => $p->utilizationRate())->first(),
        ]);
    }
}
