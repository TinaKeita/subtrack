<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::all()
            ->sortBy(fn ($s) => $s->upcomingPaymentDate()->timestamp);

        $monthlyTotal = $subscriptions->sum(fn ($s) => $s->monthlyPrice());
        $yearlyTotal  = $monthlyTotal * 12;
        $nextPayment  = $subscriptions->first();

        $byCategory = $subscriptions
            ->groupBy('category')
            ->map(fn ($group) => $group->sum(fn ($s) => $s->monthlyPrice()))
            ->sortDesc();

        return view('subscriptions.index', compact(
            'subscriptions',
            'monthlyTotal',
            'yearlyTotal',
            'nextPayment',
            'byCategory',
        ));
    }

    public function create()
    {
        return view('subscriptions.create', [
            'subscription' => new Subscription(),
        ]);
    }

    public function store(Request $request)
    {
        Subscription::create($this->validateForm($request));

        return redirect()
            ->route('subscriptions.index')
            ->with('success', 'Subscription added.');
    }

    public function edit(Subscription $subscription)
    {
        return view('subscriptions.edit', compact('subscription'));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $subscription->update($this->validateForm($request));

        return redirect()
            ->route('subscriptions.index')
            ->with('success', 'Subscription updated.');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return redirect()
            ->route('subscriptions.index')
            ->with('success', 'Subscription deleted.');
    }

    private function validateForm(Request $request): array
    {
        $data = $request->validate([
            'name'              => 'required|string|max:100',
            'price'             => 'required|numeric|min:0|max:99999',
            'billing_cycle'     => 'required|in:monthly,yearly',
            'next_payment_date' => 'required|date|after_or_equal:today',
            'category'          => 'required|in:' . implode(',', array_keys(Subscription::CATEGORIES)),
        ]);

        $data['is_trial'] = $request->boolean('is_trial');

        return $data;
    }
}