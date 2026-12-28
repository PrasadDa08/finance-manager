<?php

namespace App\Http\Controllers;

use App\Services\ConsentService;
use Illuminate\Http\Request;

class TermsController extends Controller
{
    public function accept(Request $request, ConsentService $consent)
    {
        $request->validate([
            'terms_accepted' => 'required|accepted',
        ]);

        $user = $request->user();
        $consent->accept($user, 'reaccept_profile', $request);

        return response()->json([
            'success' => true,
            'message' => 'Terms accepted',
            'user' => $user->fresh(),
        ]);
    }

    public function withdraw(Request $request, ConsentService $consent)
    {
        $user = $request->user();
        $consent->withdraw($user, $request);

        return response()->json([
            'success' => true,
            'message' => 'Consent withdrawn. Accept Terms again to use the app.',
            'user' => $user->fresh(),
        ]);
    }
}
