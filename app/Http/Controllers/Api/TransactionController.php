<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1'],
            'month' => ['sometimes', 'integer', 'between:1,12'],
            'year' => ['sometimes', 'integer'],
        ]);

        $userWalletIds = $request->user()->wallets()->pluck('id');

        $query = Transaction::with(['wallet.currency', 'category'])
            ->whereIn('wallet_id', $userWalletIds)
            ->orderByDesc('date')
            ->orderByDesc('id');

        if ($request->filled('month')) {
            $query->whereMonth('date', (int) $request->input('month'));
        }

        if ($request->filled('year')) {
            $query->whereYear('date', (int) $request->input('year'));
        }

        $perPage = (int) $request->input('per_page', 25);
        $paginator = $query->paginate($perPage);

        $paginator->getCollection()->transform(function (Transaction $transaction) {
            return $this->formatTransaction($transaction);
        });

        return response()->json($paginator);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'wallet_id' => ['required', 'integer', Rule::exists('money_lover_wallets', 'id')],
                'category_id' => ['required', 'integer', Rule::exists('money_lover_categories', 'id')],
                'amount' => ['required', 'integer', 'min:1'],
                'date' => ['required', 'date_format:Y-m-d'],
                'note' => ['nullable', 'string'],
            ]);
        } catch (ValidationException $exception) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field',
                'errors' => $exception->errors(),
            ], 422);
        }

        $wallet = Wallet::find($validated['wallet_id']);

        if (! $wallet || $wallet->user_id !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field',
                'errors' => [
                    'wallet_id' => ['The selected wallet id is invalid.'],
                ],
            ], 422);
        }

        $transaction = Transaction::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Transaction added successful',
            'data' => $transaction->fresh(),
        ], 201);
    }

    public function destroy(Request $request, int $transactionId): JsonResponse
    {
        $transaction = Transaction::with('wallet')->find($transactionId);

        if (! $transaction) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not found',
            ], 404);
        }

        if ($transaction->wallet->user_id !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Forbidden access',
            ], 403);
        }

        $transaction->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Transaction deleted successful',
        ]);
    }

    private function formatTransaction(Transaction $transaction): array
    {
        $wallet = $transaction->wallet;

        return [
            'id' => $transaction->id,
            'category_id' => $transaction->category_id,
            'wallet_id' => $transaction->wallet_id,
            'amount' => $transaction->amount,
            'note' => $transaction->note,
            'date' => $transaction->date->format('Y-m-d'),
            'created_at' => $transaction->created_at,
            'updated_at' => $transaction->updated_at,
            'wallet' => [
                'id' => $wallet->id,
                'user_id' => $wallet->user_id,
                'name' => $wallet->name,
                'created_at' => $wallet->created_at,
                'updated_at' => $wallet->updated_at,
                'deleted_at' => $wallet->deleted_at,
                'currency_code' => $wallet->currency->code,
            ],
            'category' => $transaction->category,
        ];
    }
}
