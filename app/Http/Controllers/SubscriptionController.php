<?php

namespace App\Http\Controllers;

use App\Enums\BillingCycle;
use App\Enums\SubscriptionStatus;
use App\Http\Requests\SubscriptionRequest;
use App\Models\Subscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        $subscriptions = $request->user()->subscriptions()
            ->with('category')
            ->orderBy('next_payment_date')
            ->paginate(15);

        return view('subscriptions.index', compact('subscriptions'));
    }

    public function create(Request $request): View
    {
        return view('subscriptions.create', $this->formData($request));
    }

    public function store(SubscriptionRequest $request): RedirectResponse
    {
        $request->user()->subscriptions()->create($request->validated());

        return redirect()->route('subscriptions.index')->with('status', __('Subskrypcja została dodana.'));
    }

    public function edit(Request $request, Subscription $subscription): View
    {
        Gate::authorize('update', $subscription);

        return view('subscriptions.edit', $this->formData($request) + compact('subscription'));
    }

    public function update(SubscriptionRequest $request, Subscription $subscription): RedirectResponse
    {
        Gate::authorize('update', $subscription);
        $subscription->update($request->validated());

        return redirect()->route('subscriptions.index')->with('status', __('Subskrypcja została zmieniona.'));
    }

    public function destroy(Subscription $subscription): RedirectResponse
    {
        Gate::authorize('delete', $subscription);
        $subscription->delete();

        return redirect()->route('subscriptions.index')->with('status', __('Subskrypcja została usunięta.'));
    }

    private function formData(Request $request): array
    {
        return [
            'categories' => $request->user()->categories()->orderBy('name')->get(),
            'cycles' => BillingCycle::cases(),
            'statuses' => SubscriptionStatus::cases(),
        ];
    }
}