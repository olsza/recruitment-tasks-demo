<div>
    <h1>{{ __('Task :number', ['number' => 2]) }}</h1>
    <p>{{ __('A list of the individual characters that appear in the column, separated by commas.') }}</p>
    <input type="text" wire:model.live.debounce="charsColumnString" class="px-3 py-2 border rounded w-full" placeholder="{{ __('List of single characters') }}" />
    <button wire:click="setDefaultList" class="button button-smal mt-3 px-4 py-2 bg-gray-500 text-black rounded">
        {{ __('Default list') }}
    </button>
    <div>
        @error('charsColumnString')
            <span class="error text-red-600">{{ $message }}</span>
        @enderror
    </div>
    <div>
        @error('charsColumns')
           <span class="error text-red-600">{{ $message }}</span>
        @enderror
    </div>
    <hr>
    <div class="mt-10 w-auto px-3 py-2 border rounded">
    <label for="positions" class="mt-10 pr-2">{{ __('Positions:') }}</label>
    <input name="position" type="text" wire:model.live.debounce="position" placeholder="{{ __('e.g. AB32') }}" />
    </div>
    <div>
        @error('position')
            <span class="error text-red-600">{{ $message }}</span>
        @enderror
    </div>
    <div class="mt-3">
        <button wire:click="checkPositions" class="px-4 py-2 bg-blue-500 text-white rounded">
            {{ __('Check Positions') }}
        </button>
    </div>

    @if($result)
        <div class="mt-5 p-4 border rounded bg-gray-50">
            <h2 class="font-semibold mb-2">{{ __('Result:') }}</h2>
            <p>{{ $result }}</p>
        </div>
    @endif
</div>
