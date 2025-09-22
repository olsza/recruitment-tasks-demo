<footer class="mt-8 w-full text-center text-[13px] leading-[20px] text-[#706f6c] dark:text-[#A1A09A]">
    <div class="flex flex-col items-center gap-1">
        <div>© <span id="year">{{ date('Y') }}</span> Olsza</div>
        <div class="text-[12px] opacity-80">
            {{ __('Version: :number', ['number' => $appVersion]) }}
        </div>
    </div>
</footer>

