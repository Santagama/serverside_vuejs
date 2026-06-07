<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Wallet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class WalletController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $wallets = $request->user()
            ->wallets()
            ->with('currency')
            ->orderBy('id')
            ->get()
            ->map(fn (Wallet $wallet) => $this->formatWallet($wallet, true));

        return response()->json([
            'status' => 'success',
            'message' => 'Get all wallets successful',
            'data' => [
                'wallets' => $wallets,
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string'],
                'currency_code' => [
                    'required',
                    'string',
                    Rule::exists('money_lover_currencies', 'code'),
                ],
            ]);
        } catch (ValidationException $exception) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field',
                'errors' => $exception->errors(),
            ], 422);
        }

        $currency = Currency::where('code', $validated['currency_code'])->firstOrFail();

        $wallet = $request->user()->wallets()->create([
            'name' => $validated['name'],
            'currency_id' => $currency->id,
        ]);

        $wallet->load('currency');

        return response()->json([
            'status' => 'success',
            'message' => 'Wallet added successful',
            'data' => $this->formatWallet($wallet, false),
        ], 201);
    }

    public function show(Request $request, int $walletId): JsonResponse
    {
        $wallet = Wallet::with('currency')->find($walletId);

        if (! $wallet) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not found',
            ], 404);
        }

        if ($wallet->user_id !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Forbidden access',
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Get detail wallet successful',
            'data' => $this->formatWallet($wallet, true),
        ]);
    }

    public function update(Request $request, int $walletId): JsonResponse
    {
        $wallet = Wallet::with('currency')->find($walletId);

        if (! $wallet) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not found',
            ], 404);
        }

        if ($wallet->user_id !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Forbidden access',
            ], 403);
        }

        try {
            $validated = $request->validate([
                'name' => ['required', 'string'],
            ]);
        } catch (ValidationException $exception) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field',
                'errors' => $exception->errors(),
            ], 422);
        }

        $wallet->update([
            'name' => $validated['name'],
        ]);

        $wallet->refresh()->load('currency');

        return response()->json([
            'status' => 'success',
            'message' => 'Wallet updated successful',
            'data' => $this->formatWallet($wallet, false),
        ]);
    }

    public function destroy(Request $request, int $walletId): JsonResponse
    {
        $wallet = Wallet::find($walletId);

        if (! $wallet) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not found',
            ], 404);
        }

        if ($wallet->user_id !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Forbidden access',
            ], 403);
        }

        $wallet->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Wallet deleted successful',
        ]);
    }

    private function formatWallet(Wallet $wallet, bool $includeBalance): array
    {
        $data = [
            'id' => $wallet->id,
            'user_id' => $wallet->user_id,
            'name' => $wallet->name,
            'created_at' => $wallet->created_at,
            'updated_at' => $wallet->updated_at,
            'deleted_at' => $wallet->deleted_at,
            'currency_code' => $wallet->currency->code,
        ];

        if ($includeBalance) {
            $data['balance'] = $wallet->calculateBalance();
        }

        return $data;
    }
}
