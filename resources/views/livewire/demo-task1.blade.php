<div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
    <input type="date" wire:model.blur="date">
    <p>{{ __('Selected date: :date', ['date' =>  $date ]) }}</p>
</div>
