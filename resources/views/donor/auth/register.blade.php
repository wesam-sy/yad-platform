
<x-guest-layout>

    <h1 class="text-2xl font-bold mb-4">{{ __('donor_register.title') }}</h1>
  

    <form method="POST" action="{{ route('donor.register.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block mb-1">{{ __('donor_register.form.name') }}</label>
            <input type="text" name="name" value="{{ old('name') }}" class="border rounded w-full p-2">
            @error('name') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="block mb-1">{{ __('donor_register.form.email') }}</label>
            <input type="email" name="email" value="{{ old('email') }}" class="border rounded w-full p-2">
            @error('email') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="block mb-1">{{ __('donor_register.form.phone') }}</label>
            <input type="text" name="phone" value="{{ old('phone') }}" class="border rounded w-full p-2">
            @error('phone') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="block mb-1">{{ __('donor_register.form.national_id') }}</label>
            <input type="text" name="national_id" value="{{ old('national_id') }}" class="border rounded w-full p-2">
            @error('national_id') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="block mb-1">{{ __('donor_register.form.address') }}</label>
            <textarea name="address" class="border rounded w-full p-2">{{ old('address') }}</textarea>
            @error('address') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="block mb-1">{{ __('donor_register.form.preferred_donation_type') }}</label>
            <select name="preferred_donation_type" class="border rounded w-full p-2">
                <option value="">{{ __('donor_register.form.preferred_placeholder') }}</option>
                @foreach(__('donor_register.form.types') as $key => $label)
                    <option value="{{ $key }}" @selected(old('preferred_donation_type') === $key)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" id="recurring" name="is_recurring_donor" value="1"
                @checked(old('is_recurring_donor'))>
            <label for="recurring">{{ __('donor_register.form.recurring') }}</label>
        </div>

        <div>
            <label class="block mb-1">{{ __('donor_register.form.notes') }}</label>
            <textarea name="notes" class="border rounded w-full p-2">{{ old('notes') }}</textarea>
        </div>

        <div>
            <label class="block mb-1">{{ __('donor_register.form.password') }}</label>
            <input type="password" name="password" class="border rounded w-full p-2">
        </div>

        <div>
            <label class="block mb-1">{{ __('donor_register.form.password_confirmation') }}</label>
            <input type="password" name="password_confirmation" class="border rounded w-full p-2">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            {{ __('donor_register.form.submit') }}
        </button>
    </form>
</x-guest-layout>