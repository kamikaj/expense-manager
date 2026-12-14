<?php

namespace App\Http\Controllers;

use App\Enums\SubscriptionStatus;
use App\Models\Expense;
use App\Services\SubscriptionProcessor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, SubscriptionProcessor $processor): View
    {
        $user = $request->user();
        $processor->process($user);

        $start = now()->startOfMonth();
        $end = now()->endOfMonth();
        $prevStart = now()->subMonthNoOverflow()->startOfMonth();
        $prevEnd = now()->subMonthNoOverflow()->endOfMonth();

        $monthTotal = (float) Expense::where('user_id', $user->id)
            ->whereBetween('spent_at', [$start->toDateString(), $end->toDateString()])
            ->sum('amount');

        $prevMonthTotal = (float) Expense::where('user_id', $user->id)
            ->whereBetween('spent_at', [$prevStart->toDateString(), $prevEnd->toDateString()])
            ->sum('amount');

        $byCategory = Expense::where('user_id', $user->id)
            ->whereBetween('spent_at', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->with('category')
            ->get();

        $activeSubscriptions = $user->subscriptions()
            ->where('status', SubscriptionStatus::Active->value)
            ->get();

        $subscriptionsMonthly = round($activeSubscriptions->sum(fn ($s) => $s->monthlyCost()), 2);

        $upcoming = $user->subscriptions()
            ->with('category')
            ->where('status', SubscriptionStatus::Active->value)
            ->whereBetween('next_payment_date', [today()->toDateString(), today()->addDays(14)->toDateString()])
            ->orderBy('next_payment_date')
            ->get();

        $recent = Expense::where('user_id', $user->id)
            ->with('category')
            ->orderByDesc('spent_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();
        
        $monthStart = now()->startOfMonth();
        $daysInMonth = $monthStart->daysInMonth;

        $totals = Expense::where('user_id', $user->id)
            ->whereBetween('spent_at', [$monthStart->toDateString(), now()->endOfMonth()->toDateString()])
            ->selectRaw('DAY(spent_at) as day, SUM(amount) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $chartLabels = [];
        $chartValues = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $chartLabels[] = $d;
            $chartValues[] = round((float) ($totals[$d] ?? 0), 2);
        }

        return view('dashboard', compact(
            'monthTotal', 'prevMonthTotal', 'byCategory',
            'subscriptionsMonthly', 'activeSubscriptions', 'upcoming', 'recent', 
            'chartLabels', 'chartValues' 
        ));
    }
}