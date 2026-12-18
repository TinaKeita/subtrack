@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <h1>Your subscriptions</h1>
        <p class="muted">Everything you pay for regularly, in one place.</p>
    </div>

    <section class="stats">
        <div class="card stat">
            <span class="stat-label">Monthly spend</span>
            <span class="stat-value">€{{ number_format($monthlyTotal, 2) }}</span>
        </div>

        <div class="card stat">
            <span class="stat-label">Yearly spend</span>
            <span class="stat-value">€{{ number_format($yearlyTotal, 2) }}</span>
        </div>

        <div class="card stat">
            <span class="stat-label">Subscriptions</span>
            <span class="stat-value">{{ $subscriptions->count() }}</span>
        </div>

        <div class="card stat">
            <span class="stat-label">Next payment</span>
            @if ($nextPayment)
                <span class="stat-value">{{ $nextPayment->upcomingPaymentDate()->format('M j') }}</span>
                <span class="stat-note">{{ $nextPayment->name }} · €{{ number_format($nextPayment->price, 2) }}</span>
            @else
                <span class="stat-value">—</span>
            @endif
        </div>
    </section>

    @if ($subscriptions->isEmpty())
        <div class="card empty">
            <h2>No subscriptions yet</h2>
            <p class="muted">Add your first one to see where your money goes every month.</p>
            <a href="{{ route('subscriptions.create') }}" class="btn btn-primary">+ Add subscription</a>
        </div>
    @else
        <section class="card">
            <h2 class="card-title">Monthly spend by category</h2>

            <div class="category-bar">
                @foreach ($byCategory as $category => $amount)
                    @php $percent = $monthlyTotal > 0 ? $amount / $monthlyTotal * 100 : 0; @endphp
                    <div class="cat-{{ $category }}" style="width: {{ $percent }}%"></div>
                @endforeach
            </div>

            <ul class="legend">
                @foreach ($byCategory as $category => $amount)
                    <li>
                        <span class="dot cat-{{ $category }}"></span>
                        {{ \App\Models\Subscription::CATEGORIES[$category] ?? 'Other' }}
                        <strong>€{{ number_format($amount, 2) }}</strong>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="card list">
            <h2 class="card-title">All subscriptions</h2>

            @foreach ($subscriptions as $subscription)
                @php $days = $subscription->daysUntilPayment(); @endphp

                <div class="row">
                    <div class="avatar cat-{{ $subscription->category }}">
                        {{ mb_strtoupper(mb_substr($subscription->name, 0, 1)) }}
                    </div>

                    <div class="row-main">
                        <div class="row-name">
                            {{ $subscription->name }}
                            @if ($subscription->is_trial)
                                <span class="badge badge-trial">Trial</span>
                            @endif
                        </div>
                        <div class="muted small">
                            {{ $subscription->categoryLabel() }} · {{ ucfirst($subscription->billing_cycle) }}
                        </div>
                    </div>

                    <div class="row-date">
                        <div>{{ $subscription->upcomingPaymentDate()->format('M j, Y') }}</div>
                        @if ($days === 0)
                            <span class="badge badge-warning">Today</span>
                        @elseif ($days <= 7)
                            <span class="badge badge-warning">In {{ $days }} {{ $days === 1 ? 'day' : 'days' }}</span>
                        @else
                            <span class="muted small">In {{ $days }} days</span>
                        @endif
                    </div>

                    <div class="row-price">
                        <div class="price">€{{ number_format($subscription->price, 2) }}</div>
                        <div class="muted small">/ {{ $subscription->billing_cycle === 'yearly' ? 'year' : 'month' }}</div>
                    </div>

                    <div class="row-actions">
                        <a href="{{ route('subscriptions.edit', $subscription) }}" class="btn btn-ghost">Edit</a>

                        <form action="{{ route('subscriptions.destroy', $subscription) }}" method="POST"
                              onsubmit="return confirm('Delete this subscription?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </section>
    @endif
@endsection