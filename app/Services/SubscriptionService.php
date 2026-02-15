<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Plan;
use App\Models\Subscription;

class SubscriptionService 
{
    // subscribe a comapany to a plan
    public function subscription(Company $company, Plan $plan) {
        return Subscription::updateOrCreate(
            ['company_id' => $company->id],
            [
                'plan_id' => $plan->id,
                'start_date' => now(),
                'end_date' => now()->addDays($plan->duration_days),
                'status' => 'active'
            ]
        );
    }

    /**
     * Check if company subscription is active
     */
    public function isActive(Company $company) {
        
        $subscription =  $company->subsription;

        if (!$subscription) {
            return false;
        }

        // Auto-expire if end_date passed
        if(now()->gt($subscription->end_date)) {
            $subscription->update(['status' => 'expired']);
            return false;
        }

        return $subscription->status === 'active';
    }
}