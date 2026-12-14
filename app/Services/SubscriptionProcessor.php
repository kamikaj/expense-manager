<?php

namespace App\Services;

use App\Enums\SubscriptionStatus;
use App\Models\Expense;
use App\Models\Subscription;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class SubscriptionProcessor
{
    public function process(?User $user = null): int
    {
        $today = today();
        $created = 0;

        Subscription::query()
            ->when($user, fn ($query) => $query->where('user_id', $user->id))
            ->where('status', SubscriptionStatus::Active->value)
            ->whereDate('next_payment_date', '<=', $today)
            ->eachById(function (Subscription $subscription) use ($today, &$created) {
                $created += $this->processSubscription($subscription->id, $today);
            });

        return $created;
    }

    private function processSubscription(int $id, CarbonInterface $today): int
    {
        return DB::transaction(function () use ($id, $today) {
            $subscription = Subscription::lockForUpdate()->find($id);

            if (! $subscription
                || $subscription->status !== SubscriptionStatus::Active
                || $subscription->next_payment_date->gt($today)) {
                return 0;
            }

            $count = 0;
            $date = $subscription->next_payment_date;

            while ($date->lte($today)) {
                Expense::forceCreate([
                    'user_id' => $subscription->user_id,
                    'category_id' => $subscription->category_id,
                    'subscription_id' => $subscription->id,
                    'amount' => $subscription->amount,
                    'spent_at' => $date->toDateString(),
                    'note' => $subscription->name,
                ]);

                $count++;
                $date = $subscription->billing_cycle->nextDate($date);
            }

            $subscription->update(['next_payment_date' => $date]);

            return $count;
        });
    }
}