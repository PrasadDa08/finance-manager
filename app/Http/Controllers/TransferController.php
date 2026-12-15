<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transfer;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth('sanctum')->user();

        $month = $request->query('month', now()->format('Y-m'));

        $perPage = min(max((int) $request->query('per_page', 12), 10), 15);

        $monthStart = Carbon::createFromFormat('Y-m', $month)->startOfMonth()->toDateString();

        $monthEnd = Carbon::createFromFormat('Y-m', $month)->endOfMonth()->toDateString();

        $transfers = Transfer::with(['fromAccount:id,name', 'toAccount:id,name'])->where('user_id', $user->id)->whereBetween('transfer_date', [$monthStart, $monthEnd])->orderBy('transfer_date', 'desc')->orderBy('id', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Fetched Transfers successfully',
            'data' => $transfers->items(),
            'meta' => [
                'month' => $month,
                'current_page' => $transfers->currentPage(),
                'last_page' => $transfers->lastPage(),
                'per_page' => $transfers->perPage(),
                'total' => $transfers->total(),
            ]
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'from_account_id' => 'required|integer|exists:accounts,id',
            'to_account_id' => 'required|integer|exists:accounts,id|different:from_account_id',
            'amount' => 'required|numeric|min:0.01',
            'note' => 'nullable|string|max:255',
            'transfer_date' => 'date|required',
        ]);

        $user = auth('sanctum')->user();

        $fromAccountCheck = Account::where('user_id', $user->id)->where('id', $validated['from_account_id'])->exists();

        $toAccountCheck = Account::where('user_id', $user->id)->where('id', $validated['to_account_id'])->exists();

        if (!$fromAccountCheck || !$toAccountCheck) {
            return response()->json([
                'success' => false,
                'message' => "Accounts dosen't belongs to the user",
            ], 403);
        }

        $transfer = Transfer::create([
            'user_id' => $user->id,
            'from_account_id' => $request->from_account_id,
            'to_account_id' => $request->to_account_id,
            'amount' => $request->amount,
            'note' => $request->note ?? null,
            'transfer_date' => $request->transfer_date ?? Carbon::now()->format("Y-m-d"),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Amount transfered successfully',
            'data' => $transfer->load(['fromAccount:id,name', 'toAccount:id,name']),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Transfer $transfer)
    {
        $user = auth('sanctum')->user();

        if ($transfer->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to access this data',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => "Transfer data fetched successfully",
            'data' => $transfer->load(['fromAccount:id,name', 'toAccount:id,name']),
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transfer $transfer)
    {
        $validated = $request->validate([
            'from_account_id' => 'required|integer|exists:accounts,id',
            'to_account_id' => 'required|integer|exists:accounts,id|different:from_account_id',
            'amount' => 'required|numeric|min:0.01',
            'note' => 'nullable|string',
            'transfer_date' => 'date|required',
        ]);

        $user = auth('sanctum')->user();

        $fromAccountCheck = Account::where('user_id', $user->id)->where('id', $validated['from_account_id'])->exists();

        $toAccountCheck = Account::where('user_id', $user->id)->where('id', $validated['to_account_id'])->exists();

        if (!$fromAccountCheck || !$toAccountCheck) {
            return response()->json([
                'success' => false,
                'message' => "Accounts dosen't belongs to the user",
            ], 403);
        }

        if ($user->id !== $transfer->user_id) {
            return response()->json([
                'success' => false,
                'message' => "You are not authorized to perform this action",
            ], 403);
        }



        $validated['transfer_date'] = $validated['transfer_date'] ? $validated['transfer_date'] : Carbon::now()->format("Y-m-d");

        $transfer->update($validated);

        return response()->json([
            'success' => true,
            'message' => "Transfer data updated successfully",
            'data' => $transfer->fresh()->load(['fromAccount:id,name', 'toAccount:id,name']),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy(Transfer $transfer)
    {
        $user = auth('sanctum')->user();

        if ($user->id !== $transfer->user_id) {
            return response()->json([
                'success' => false,
                'message' => "You are not authorized to perform this action"
            ], 403);
        }

        $transfer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Transfer details are deleted successfully',
        ], 200);
    }
}
