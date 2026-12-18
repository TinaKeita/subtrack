@extends('layouts.app')

@section('title', 'Edit ' . $subscription->name)

@section('content')
    <div class="form-page">
        <a href="{{ route('subscriptions.index') }}" class="back">← Back to dashboard</a>

        <div class="card">
            <h1>Edit {{ $subscription->name }}</h1>
            <p class="muted">Change anything and save.</p>

            <form action="{{ route('subscriptions.update', $subscription) }}" method="POST">
                @csrf
                @method('PUT')

                @include('subscriptions._form')

                <div class="form-actions">
                    <a href="{{ route('subscriptions.index') }}" class="btn btn-ghost">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection