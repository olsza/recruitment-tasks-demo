<div class="header flex flex-col">
    <p>{{ __('Selected date: :date', ['date' =>  $date ]) }}</p>
        <div class="body">
            <div class="max-w-sm mx-auto p-4">
                <!-- Nagłówek dni tygodnia -->
                <div class="grid grid-cols-7 text-center text-xs font-semibold uppercase mb-2">
                    <div class="py-1 text-gray-600">Pn</div>
                    <div class="py-1 text-gray-600">Wt</div>
                    <div class="py-1 text-gray-600">Śr</div>
                    <div class="py-1 text-gray-600">Cz</div>
                    <div class="py-1 text-gray-600">Pt</div>
                    <div class="py-1 text-gray-600">So</div>
                    <div class="py-1 text-red-600">Nd</div>
                </div>

                <!-- Tygodnie (przykład: Wrzesień 2025) -->
                <div class="flex flex-col gap-1 text-xs">
                    @foreach ($data as $week)
                    <div class="grid grid-cols-7 gap-1">
                        @foreach($week as $dayNumber)
                        <div @class([
                            'aspect-square p-1 border rounded',
//                            'bg-blue-500 text-white' => $dayNumber == \Carbon\Carbon::parse($date)->day,
                            'text-gray-300 border-dashed border-gray' => $dayNumber == empty($dayNumber),
                            'text-red-600' => $dayNumber !== null && $loop->last,
//                            'text-gray-800' => $dayNumber !== null && !\Carbon\Carbon::createFromDate($year, $month, $dayNumber)->isSunday(),
])>
                            {{ $dayNumber }}
                        </div>
{{--                        <div class="aspect-square p-1 border rounded text-gray-300 text-red-600">7</div>--}}
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

</div>
