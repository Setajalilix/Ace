@props(['show' => 'open', 'wide' => false, 'compact' => false, 'close' => null])

@php
    $widthClass = $wide ? 'max-w-lg' : 'max-w-md';
    $closeAction = $close ?? ($show.' = false');
@endphp

<div x-show="{{ $show }}" x-cloak
     class="ace-modal-root fixed inset-0 z-[60] overflow-hidden"
     @keydown.escape.window="{{ $closeAction }}">
    <div class="fixed inset-0 bg-[#3D3229]/40 backdrop-blur-[2px] transition-opacity" @click="{{ $closeAction }}"></div>

    <div class="ace-modal-wrap fixed inset-0 flex flex-col justify-end sm:justify-center sm:p-6 pointer-events-none">
        <div {{ $attributes->merge(['class' => "ace-modal-dialog relative w-full {$widthClass} pointer-events-auto mx-auto sm:px-0"]) }}
             @click.stop @mousedown.stop @touchstart.stop>
            <div class="ace-modal-panel flex flex-col max-h-[min(88dvh,calc(100dvh-1rem-env(safe-area-inset-bottom,0px)))] sm:max-h-[min(92dvh,40rem)]">
                <div class="ace-modal-scroll flex-1 overflow-y-auto overscroll-contain p-5 sm:p-6 min-h-0 -webkit-overflow-scrolling-touch">
                    {{ $slot }}
                </div>
                @isset($footer)
                    <div class="shrink-0 border-t border-[#EDE5DA] bg-white px-5 py-4 sm:px-6 pb-[max(1rem,env(safe-area-inset-bottom,0px))] sm:pb-4">
                        {{ $footer }}
                    </div>
                @endisset
            </div>
        </div>
    </div>
</div>
