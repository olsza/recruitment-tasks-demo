<div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
    <div class="mb-4 w-full">
        <div class="order-1 mb-4 w-auto">
            <input type="date" wire:model.live.debounce="date" class="px-3 py-2 border rounded" />
        </div>
        <div class="order-2 mt-4 w-full">
            @livewire('showCalendar', ['date' => $date], key($date))
        </div>
    </div>
</div>
