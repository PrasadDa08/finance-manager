<?php

namespace App\Http\Controllers;

use App\Services\Insights\FinanceSnapshotBuilder;
use App\Services\Insights\InsightDetector;
use Illuminate\Http\Request;

class InsightController extends Controller
{
    public function index(Request $request, FinanceSnapshotBuilder $builder, InsightDetector $detector)
    {
        $user = auth('sanctum')->user();

        $month = substr($request->query('month', now()->format('Y-m')), 0, 7);

        $snapshot = $builder->build($user, $month);

        $insights = $detector->detect($snapshot);


        return response()->json([
            'success' => true,
            'message' => 'Insights fetched successfully',
            'data' => [
                'month' => $snapshot['month'],
                'summary' => $snapshot['summary'],
                'insights' => $insights,
            ],
        ]);
    }
}
