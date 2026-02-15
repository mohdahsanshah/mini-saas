<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubscribeRequest;
use App\Models\Plan;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function __construct(protected SubscriptionService $subscriptionService)
    {
    }

    /**
     * Subscribe company to a plan
     */
    public function subscribe(SubscribeRequest $request)
    {
        $data = $request->validated();

        try {
            $user = $request->user();
            $company = $user->company;
            $plan = Plan::findOrFail($data['plan_id']);

            // Use the subscription service to handle subscription logic
            $subscription = $this->subscriptionService->subscription($company, $plan);

            return response()->json([
                'success' => true,
                'message' => 'Subscription created successfully',
                'data' => [
                    'subscription_id' => $subscription->id,
                    'company_id' => $subscription->company_id,
                    'plan_id' => $subscription->plan_id,
                    'start_date' => $subscription->start_date,
                    'end_date' => $subscription->end_date,
                    'status' => $subscription->status
                ]
            ], 201);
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
