<?php

namespace App\Http\Controllers;

use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    public function __construct(protected SubscriptionService $subscriptionService)
    {
    }

    /**
     * Get allowed features based on subscription status
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();
            $company = $user->company;

            // Check if subscription is active
            if (!$this->subscriptionService->isActive($company)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Subscription expired',
                    'features' => []
                ], 403);
            }

            // Return available features for active subscription
            $features = [
                'user_management',
                'reports',
                'analytics'
            ];

            return response()->json([
                'success' => true,
                'message' => 'Features fetched successfully',
                'features' => $features
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'error' => $th->getMessage(),
                'message' => 'Something went wrong',
                'features' => []
            ], 400);
        }
    }
}
