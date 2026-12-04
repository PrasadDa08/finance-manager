<?php

namespace App\Http\Controllers;

use App\Services\Insights\ChatInsightDetector;
use App\Services\Insights\FinanceSnapshotBuilder;
use Illuminate\Http\Request;

class InsightChatController extends Controller
{
    private function monthFor(string $questionId): string
    {
        return match ($questionId) {
            'summary_last' => now()->subMonth()->format('Y-m'),
            default => now()->subMonth()->format('Y-m'),
        };
    }

    public function chats(Request $request, FinanceSnapshotBuilder $builder, ChatInsightDetector $chatDetector)
    {
        $questionId = $request->question_id;

        $user = auth('sanctum')->user();

        $month = $this->monthFor($questionId);

        $snapshot = $builder->build($user, $month);

        $chatAns = $chatDetector->ans($snapshot, $questionId);


        return response()->json([
            'success' => true,
            'message' => 'Fetched chat ans successfully',
            'data' => [
                'answer' => $chatAns,
            ]
        ]);
    }
}
