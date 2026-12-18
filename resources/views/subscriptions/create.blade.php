@extends('layouts.app')

@section('title', 'Add subscription')

@section('content')
    <div class="form-page">
        <a href="{{ route('subscriptions.index') }}" class="back">← Back to dashboard</a>

        <div class="card">
            <h1>Add subscription</h1>
            <p class="muted">Fill in the details and we'll keep track of the payments.</p>

            <form action="{{ route('subscriptions.store') }}" method="POST">
                @csrf

                @include('subscriptions._form')

                <div class="form-actions">
                    <a href="{{ route('subscriptions.index') }}" class="btn btn-ghost">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save subscription</button>
                </div>
            </form>
        </div>
    </div>
@endsection