<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    /**
     * List all available plans
     */
    public function index(Request $request)
    {
        try {
            $plans = Plan::all(['id', 'name', 'price', 'duration_days']);

            return response()->json([
                'success' => true,
                'message' => 'Plans fetched successfully',
                'data' => $plans
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'error' => $th->getMessage(),
                'message' => 'Something went wrong',
                'data' => []
            ], 400);
        }
    }
}
