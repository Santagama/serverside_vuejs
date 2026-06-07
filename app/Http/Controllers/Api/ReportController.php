<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function summaryByExpenseCategory(Request $request): JsonResponse
    {
        return $this->summaryByCategoryType($request, Category::TYPE_EXPENSE, 'Get summary by expense category successful');
    }

    public function summaryByIncomeCategory(Request $request): JsonResponse
    {
        return $this->summaryByCategoryType($request, Category::TYPE_INCOME, 'Get summary by income category successful');
    }

    private function summaryByCategoryType(Request $request, string $type, string $message): JsonResponse
    {
        $request->validate([
            'month' => ['sometimes', 'integer', 'between:1,12'],
            'year' => ['sometimes', 'integer'],
        ]);

        $userWalletIds = $request->user()->wallets()->pluck('id');

        $query = Transaction::query()
            ->select('category_id', DB::raw('SUM(amount) as amount'))
            ->whereIn('wallet_id', $userWalletIds)
            ->whereHas('category', fn ($builder) => $builder->where('type', $type))
            ->groupBy('category_id');

        if ($request->filled('month')) {
            $query->whereMonth('date', (int) $request->input('month'));
        }

        if ($request->filled('year')) {
            $query->whereYear('date', (int) $request->input('year'));
        }

        $summaries = $query->get()->map(function ($row) {
            $category = Category::find($row->category_id);

            return [
                'category' => $category,
                'amount' => (int) $row->amount,
            ];
        })->values();

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => [
                'summary' => $summaries,
            ],
        ]);
    }
}
