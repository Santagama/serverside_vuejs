<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\JsonResponse;

class CurrencyController extends Controller
{
    public function index(): JsonResponse
    {
        $currencies = Currency::orderBy('id')->get();

        return response()->json([
            'message' => 'Get all currencies successful',
            'data' => [
                'currencies' => $currencies,
            ],
        ]);
    }
}
