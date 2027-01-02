<?php

namespace App\Http\Controllers;

use App\Jobs\SendBudgetAlertMailJob;
use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Services\BudgetAlertMailService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $month = $request->query('month', now()->format('Y-m'));

        $perPage = min(max((int) $request->query('per_page', 12), 10), 15);

        $monthStart = Carbon::createFromFormat('Y-m', $month)->startOfMonth()->toDateString();

        $monthEnd = Carbon::createFromFormat('Y-m', $month)->endOfMonth()->toDateString();

        $transactions = auth('sanctum')->user()->transactions()->with('account:id,name', 'category:id,name,type,color')->whereBetween('transaction_date', [$monthStart, $monthEnd])->orderBy('transaction_date', 'desc')->orderBy('id', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            "message" => "Transactions fetched successfully",
            "data" => $transactions->items(),
            'meta' => [
                'month' => $month,
                'current_page' => $transactions->currentPage(),
                'last_page' => $transactions->lastPage(),
                'per_page' => $transactions->perPage(),
                'total' => $transactions->total(),
            ],
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:income,expense,adjustment',
            'amount' => 'required|numeric|min:0.01',
            'note' => 'nullable|string|max:255',
            'transaction_date' => 'required|date',
        ]);

        $user = auth('sanctum')->user();


        $category = Category::where('id', $validated['category_id'])->where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhereNull('user_id')->orWhere('is_default', true);
        })->first();

        $account = Account::where('id', $validated['account_id'])->where('user_id', $user->id)->first();

        if (!$account) {
            return response()->json([
                'success' => false,
                'message' => "Account doesn't belongs to user",
            ], 403);
        }

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => "Category doesn't belongs to user",
            ], 403);
        }

        if ($category->type !== $validated['type']) {
            return response()->json([
                'success' => false,
                'message' => "Category type must match transaction type"
            ], 403);
        }

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'account_id' => $validated['account_id'],
            'category_id' => $validated['category_id'],
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'note' => $validated['note'] ?? null,
            'transaction_date' => $validated['transaction_date']
        ]);


        // app(BudgetAlertMailService::class)->checkForUser($user, $transaction->account_id);
        SendBudgetAlertMailJob::dispatch($user->id, $transaction->account_id);

        return response()->json([
            'success' => true,
            'message' => "Transaction added successfully",
            'data' => $transaction->load('account:id,name,opening_balance'),
        ], 201);
    }

    public function show(Transaction $transaction)
    {
        $user = auth('sanctum')->user();

        if ($transaction->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => "Transaction doesn't belongs to you",
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => "Transaction fetched successfully",
            'data' => $transaction->load('user:id,name', 'account:id,name,type', 'category:id,name,type'),
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:income,expense,adjustment',
            'amount' => 'required|numeric|min:0.01',
            'note' => 'nullable|string|max:255',
            'transaction_date' => 'required|date',
        ]);

        $user = auth('sanctum')->user();

        if ($transaction->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => "Transaction doesn't belongs to you"
            ], 403);
        }

        $category = Category::where('id', $validated['category_id'])->where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhereNull('user_id')->orWhere('is_default', true);
        })->first();

        $account = Account::where('id', $validated['account_id'])->where('user_id', $user->id)->first();

        if (!$account) {
            return response()->json([
                'success' => false,
                'message' => "Account doesn't belongs to user",
            ], 403);
        }

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => "Category doesn't belongs to user",
            ], 403);
        }

        if ($category->type !== $validated['type']) {
            return response()->json([
                'success' => false,
                'message' => "Category type must match transaction type"
            ], 403);
        }

        $transaction->update($validated);

        // app(BudgetAlertMailService::class)->checkForUser($user, $validated['account_id']);
        SendBudgetAlertMailJob::dispatch($user->id, $validated['account_id']);

        return response()->json([
            'success' => true,
            'message' => 'Transaction updated successfully',
            'data' => $transaction->fresh()->load('user:id,name', 'account:id,name,type', 'category:id,name,type'),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        $user = auth('sanctum')->user();

        if ($transaction->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => "Transaction doesn't belongs to you",
            ], 403);
        }

        $transaction->delete();

        // app(BudgetAlertMailService::class)->checkForUser($user, $transaction->account_id);
        SendBudgetAlertMailJob::dispatch($user->id, $transaction->account_id);

        return response()->json([
            'success' => true,
            'message' => 'Transaction deleted sucessfully',
        ], 200);
    }
}
