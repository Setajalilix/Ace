@extends('layouts.app')
@section('title', 'تقویم — '.config('app.name'))
@section('content')
@php
    $weekdayNames = ['یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه', 'شنبه'];
    $weekdayShort = ['یک', 'دو', 'سه', 'چهار', 'پنج', 'جمعه', 'شنبه'];
@endphp
<div class="flex flex-col gap-4 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="page-title">تقویم</h1>
            <p class="text-sm text-[#A8958B] mt-1">{{ $jalaliLabel }}</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap cal-cal-toolbar">
            <a href="{{ route('calendar.index', ['view' => $view, 'date' => $prevDate->toDateString()]) }}" class="btn-secondary px-3 min-w-[2.75rem]">&rarr;</a>
            <a href="{{ route('calendar.index', ['view' => $view, 'date' => today()->toDateString()]) }}" class="btn-secondary text-xs flex-1 sm:flex-none text-center">امروز</a>
            <a href="{{ route('calendar.index', ['view' => $view, 'date' => $nextDate->toDateString()]) }}" class="btn-secondary px-3 min-w-[2.75rem]">&larr;</a>
            <div class="flex gap-1.5 w-full sm:w-auto sm:ms-1">
            @foreach(['month' => 'ماه', 'week' => 'هفته', 'day' => 'روز'] as $v => $label)
                <a href="{{ route('calendar.index', ['view' => $v, 'date' => $date->toDateString()]) }}"
                   class="{{ $view === $v ? 'btn-primary' : 'btn-secondary' }} text-xs flex-1 sm:flex-none text-center">{{ $label }}</a>
            @endforeach
            </div>
        </div>
    </div>
</div>

@if($view === 'month')
    <div class="card overflow-hidden p-0">
        <div class="grid grid-cols-7 gap-px bg-[#EDE5DA]">
            @foreach($weekdayNames as $day)
                <div class="bg-[#FAF7F2] p-2 text-xs font-semibold text-[#A8958B] text-center">{{ $day }}</div>
            @endforeach
            @foreach($weeks as $week)
                @foreach($week as $day)
                    @php
                        $isCurrentMonth = $day->month === $date->month;
                        $dayTasks = $tasks->filter(fn ($t) => $t->due_date?->toDateString() === $day->toDateString());
                        $dayEvents = isset($recurrence) ? $recurrence->forDate($events, $day) : collect();
                    @endphp
                    <a href="{{ route('calendar.index', ['view' => 'day', 'date' => $day->toDateString()]) }}"
                       class="bg-white p-2 min-h-[88px] sm:min-h-[100px] block transition-all hover:bg-[#FAF7F2] {{ !$isCurrentMonth ? 'opacity-40' : '' }} {{ $day->isToday() ? 'ring-2 ring-inset ring-[#C47D5A] bg-[#FEF3E0]/40' : '' }}">
                        <div class="flex items-start justify-between gap-1">
                            <div>
                                <span class="text-sm {{ $day->isToday() ? 'font-bold text-[#C47D5A]' : 'text-[#3D3229]' }}">{{ $day->day }}</span>
                                @if($isCurrentMonth)
                                    <p class="text-[10px] text-[#A8958B]">{{ app(\App\Shared\Calendar\JalaliDateService::class)->format($day, 'j F') }}</p>
                                @endif
                            </div>
                        </div>
                        @if($isCurrentMonth && ($dayTasks->count() || $dayEvents->count()))
                            <div class="mt-1 space-y-0.5">
                                @foreach($dayTasks->take(2) as $t)
                                    <p class="text-[10px] truncate text-[#6B5B4F] bg-[#F3EDE4] rounded px-1">{{ $t->title }}</p>
                                @endforeach
                                @foreach($dayEvents->take(1) as $e)
                                    <p class="text-[10px] truncate text-[#6B9BD1]">{{ $e->title }}</p>
                                @endforeach
                            </div>
                        @endif
                    </a>
                @endforeach
            @endforeach
        </div>
    </div>
@elseif($view === 'week')
    @php
        $jalaliSvc = app(\App\Shared\Calendar\JalaliDateService::class);
        $selectedTasks = $tasks->filter(fn ($t) => $t->due_date?->toDateString() === $date->toDateString());
        $selectedEvents = $recurrence->forDate($events, $date);
        $selectedBlocks = $timeBlocks->filter(fn ($b) => $b->date->toDateString() === $date->toDateString());
    @endphp
    <div class="cal-week-scroll">
        <div class="cal-week-grid">
            @foreach($days as $day)
                @php
                    $dayTasks = $tasks->filter(fn ($t) => $t->due_date?->toDateString() === $day->toDateString());
                    $dayEvents = $recurrence->forDate($events, $day);
                    $isToday = $day->isToday();
                    $isSelected = $day->isSameDay($date);
                    $itemCount = $dayTasks->count() + $dayEvents->count();
                    $visibleTasks = $dayTasks->take(3);
                    $visibleEvents = $dayEvents->take(max(0, 4 - $visibleTasks->count()));
                    $shownCount = $visibleTasks->count() + $visibleEvents->count();
                    $remainingCount = $itemCount - $shownCount;
                @endphp
                <a href="{{ route('calendar.index', ['view' => 'week', 'date' => $day->toDateString()]) }}"
                   class="cal-week-day group {{ $isToday ? 'cal-week-day--today' : '' }} {{ $isSelected ? 'cal-week-day--selected' : '' }}">
                    <div class="cal-week-day__head">
                        <div>
                            <p class="cal-week-day__name">{{ $weekdayShort[$day->dayOfWeek] }}</p>
                            <p class="cal-week-day__num">{{ $day->format('j') }}</p>
                            <p class="cal-week-day__jalali">{{ $jalaliSvc->format($day, 'j F') }}</p>
                        </div>
                        @if($itemCount > 0)
                            <span class="cal-week-day__count">{{ $itemCount }}</span>
                        @endif
                    </div>

                    <div class="cal-week-day__body">
                        @foreach($visibleTasks as $task)
                            <span class="cal-week-pill cal-week-pill--task cal-week-pill--p{{ $task->priority->value }}">
                                <x-icon :name="$task->priority->icon()" class="w-3 h-3 shrink-0 opacity-80" />
                                <span class="truncate">{{ $task->title }}</span>
                            </span>
                        @endforeach
                        @foreach($visibleEvents as $event)
                            <span class="cal-week-pill cal-week-pill--event">
                                <x-icon name="calendar" class="w-3 h-3 shrink-0 opacity-80" />
                                <span class="truncate">{{ $event->title }}</span>
                                <span class="shrink-0 opacity-70">{{ $event->starts_at->format('H:i') }}</span>
                            </span>
                        @endforeach

                        @if($itemCount === 0)
                            <p class="cal-week-day__empty">برنامه‌ای نیست</p>
                        @elseif($remainingCount > 0)
                            <p class="cal-week-day__more">+{{ $remainingCount }} مورد دیگر</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <div class="mt-6 card-flat cal-week-detail">
        <x-calendar-day-agenda
            :date="$date"
            :tasks="$selectedTasks"
            :events="$selectedEvents"
            :timeBlocks="$selectedBlocks"
            compact
            :showDayLink="true" />
    </div>
@else
    <div class="cal-day-hero mb-5">
        <div class="cal-day-hero__glow" aria-hidden="true"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#C47D5A] mb-1">نمای روز</p>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#3D3229] {{ $date->isToday() ? 'text-[#C47D5A]' : '' }}">
                    {{ $weekdayNames[$date->dayOfWeek] }}
                </h2>
                <p class="text-lg text-[#6B5B4F] mt-1">{{ app(\App\Shared\Calendar\JalaliDateService::class)->format($date, 'j F Y') }}</p>
                <p class="text-sm text-[#A8958B] mt-1">{{ app(\App\Shared\Calendar\JalaliDateService::class)->gregorianFa($date) }}</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap cal-day-actions w-full sm:w-auto">
                @if($date->isToday())
                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#C47D5A] text-white w-full sm:w-auto text-center sm:text-start">امروز</span>
                @endif
                <button type="button" @click="openTaskCreate(@js($date->toDateString()))" class="btn-primary text-sm flex-1 sm:flex-none">
                    <x-icon name="plus" class="w-4 h-4" /> افزودن وظیفه
                </button>
                <button type="button" @click="openEventCreate(@js($date->toDateString()))" class="btn-secondary text-sm flex-1 sm:flex-none">
                    <x-icon name="calendar" class="w-4 h-4" /> افزودن رویداد
                </button>
            </div>
        </div>
    </div>

    <x-calendar-day-agenda
        :date="$date"
        :tasks="$tasks"
        :events="$events"
        :timeBlocks="$timeBlocks"
        :showHeader="false" />
@endif
@endsection
