<div class="form-grid">
    <div class="field field-full">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" placeholder="e.g. Netflix"
               value="{{ old('name', $subscription->name) }}">
        @error('name') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="price">Price (€)</label>
        <input type="number" id="price" name="price" step="0.01" min="0" placeholder="9.99"
               value="{{ old('price', $subscription->price) }}">
        @error('price') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="billing_cycle">Billing cycle</label>
        <select id="billing_cycle" name="billing_cycle">
            <option value="monthly" @selected(old('billing_cycle', $subscription->billing_cycle) === 'monthly')>Monthly</option>
            <option value="yearly" @selected(old('billing_cycle', $subscription->billing_cycle) === 'yearly')>Yearly</option>
        </select>
        @error('billing_cycle') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="next_payment_date">Next payment date</label>
        <input type="date" id="next_payment_date" name="next_payment_date"
            min="{{ today()->format('Y-m-d') }}"
            value="{{ old('next_payment_date', $subscription->exists ? $subscription->upcomingPaymentDate()->format('Y-m-d') : '') }}">
        @error('next_payment_date') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label for="category">Category</label>
        <select id="category" name="category">
            @foreach (\App\Models\Subscription::CATEGORIES as $value => $label)
                <option value="{{ $value }}" @selected(old('category', $subscription->category) === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('category') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field field-full">
        <label class="checkbox">
            <input type="checkbox" name="is_trial" value="1"
                   @checked(old('is_trial', $subscription->is_trial))>
            This is a free trial
        </label>
        <p class="hint">Use the date the trial ends as the next payment date, so you remember to cancel in time.</p>
    </div>
</div>