@extends('components.layouts.no-livewire')

@section('content')
<div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
    <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row">
        @for($t = 1; $t <= 3; $t++)
            <div class="text-[13px] leading-[20px] flex-1 p-6 pb-12 lg:p-20 bg-white dark:bg-[#161615] dark:text-[#EDEDEC] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] rounded-bl-lg rounded-br-lg lg:rounded-tl-lg lg:rounded-br-none">
                <h1 class="text-2xl font-semibold mb-4">{{ __('Task :number', ['number' => $t]) }}</h1>
                <p class="mb-4">{{ __('Task :number demo', ['number' => $t]) }}</p>
                <a class="button inline-block px-5 py-1.5 bg-[#191400] hover:bg-[#191501] text-white rounded-sm text-sm leading-normal"
                    href="{{ route('task', $t) }}">
                    {{ __('Task :number', ['number' => $t]) }}
                </a>
            </div>
        @endfor
    </main>
</div>
@endsection
