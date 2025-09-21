<div class="p-6 max-w-lg mx-auto w-1/3">

    <h1 class="text-xl font-semibold mb-3">{{ __('Task :number', ['number' => 3]) }} - {{ __('User registration') }}</h1>

    <p class="mb-4 text-sm text-gray-600">{{ __('Select account type and fill required fields.') }}</p>

    <div class="mb-4">
        <label class="inline-flex items-center mr-4">
            <input type="radio" wire:model.live.debounce="isCompany" value="0" class="mr-2" /> {{ __('Personal') }}
        </label>
        <label class="inline-flex items-center">
            <input type="radio" wire:model.live.debounce="isCompany" value="1" class="mr-2" /> {{ __('Company') }}
        </label>
    </div>

    <div class="mb-4 p-4 border rounded bg-white w-full">
        <div class="mb-3">
            <label class="block text-sm mb-1">{{ __('Email address') }}</label>
            <input type="email" wire:model.debounce="email" class="px-3 py-2 border rounded w-full" placeholder="olsza@czlowiek.it" />
            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div @class(['mb-3', 'hidden' => $isCompany])>
            <label class="block text-sm mb-1">{{ __('First name') }}</label>
            <input type="text" wire:model.debounce="first_name" class="px-3 py-2 border rounded w-full" />
            @error('first_name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div @class(['mb-3', 'hidden' => $isCompany])>
            <label class="block text-sm mb-1">{{ __('Date of birth') }}</label>
            <input type="date" wire:model.debounce="dob" class="px-3 py-2 border rounded w-full" />
            @error('dob') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div @class(['mb-3', 'hidden' => ! $isCompany])>
            <label class="block text-sm mb-1">{{ __('Company name') }}</label>
            <input type="text" wire:model.debounce="company_name" class="px-3 py-2 border rounded w-full" />
            @error('company_name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div @class(['mb-3', 'hidden' => ! $isCompany])>
            <label class="block text-sm mb-1">{{ __('Tax ID (NIP)') }}</label>
            <input type="text" wire:model.debounce="nip" class="px-3 py-2 border rounded w-full" placeholder="1234567890" />
            @error('nip') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-4">
            <button wire:click="register" class="px-4 py-2 bg-blue-500 text-white rounded">{{ __('Register') }}</button>
        </div>

        @if($statusMessage)
            <div class="mt-4 p-3 bg-gray-50 border rounded text-sm">
                {{ $statusMessage }}
            </div>
        @endif
    </div>
</div>
