<?php

namespace App\Http\Controllers;

use App\Services\Insights\FinanceSnapshotBuilder;
use Illuminate\Http\Request;

class InsightController extends Controller
{
    public function index(Request $request, FinanceSnapshotBuilder $builder)
    {
        $user = auth('sanctum')->user();

        $month = substr($request->query('month', now()->format('Y-m')), 0, 7);

        $snapshot = $builder->build($user, $month);

        return response()->json([
            'success' => true,
            'message' => 'Insights snapshot fetched successfully',
            'data' => $snapshot,
        ]);
    }
}
