@props([
    'date',
    'tasks',
    'events',
    'timeBlocks' => collect(),
    'compact' => false,
    'showDayLink' => false,
    'showHeader' => true,
])

@php
    $jalaliSvc = app(\App\Shared\Calendar\JalaliDateService::class);
    $dateStr = $date->toDateString();
    $isToday = $date->isToday();
    $schedule = collect()
        ->merge($timeBlocks->map(fn ($b) => [
            'type' => 'block',
            'time' => substr($b->start_time, 0, 5),
            'title' => $b->title,
            'meta' => substr($b->end_time, 0, 5),
        ]))
        ->merge($events->map(fn ($e) => [
            'type' => 'event',
            'time' => $e->starts_at->format('H:i'),
            'title' => $e->title,
            'meta' => $e->location,
            'event' => $e,
        ]))
        ->sortBy('time')
        ->values();
@endphp

<div class="{{ $compact ? 'space-y-4' : 'space-y-5' }}">
  @if($showHeader)
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
      <div class="flex items-center gap-2 flex-wrap">
        <h2 class="{{ $compact ? 'text-base' : 'text-lg' }} font-semibold text-[#3D3229] {{ $isToday ? 'text-[#C47D5A]' : '' }}">
          {{ $jalaliSvc->format($date, 'l، j F Y') }}
        </h2>
        @if($isToday)
          <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#C47D5A] text-white">امروز</span>
        @endif
      </div>
      <p class="text-sm text-[#A8958B] mt-0.5">{{ $jalaliSvc->gregorianFa($date, 'l، j F Y') }}</p>
    </div>
    <div class="flex items-center gap-2 flex-wrap cal-day-actions">
      <button type="button" @click="openTaskCreate(@js($dateStr))"
              class="btn-primary text-xs sm:text-sm flex-1 sm:flex-none min-w-[8rem]">
        <x-icon name="plus" class="w-4 h-4" /> افزودن وظیفه
      </button>
      <button type="button" @click="openEventCreate(@js($dateStr))"
              class="btn-secondary text-xs sm:text-sm flex-1 sm:flex-none min-w-[8rem]">
        <x-icon name="calendar" class="w-4 h-4" /> افزودن رویداد
      </button>
      @if($showDayLink)
        <a href="{{ route('calendar.index', ['view' => 'day', 'date' => $dateStr]) }}"
           class="btn-ghost text-xs sm:text-sm w-full sm:w-auto text-center">مشاهده روز ←</a>
      @endif
    </div>
  </div>
  @endif

  <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">
    <section class="card-flat lg:col-span-3 !p-4 sm:!p-5">
      <div class="flex items-center justify-between mb-3">
        <h3 class="section-label">وظایف</h3>
        <span class="text-xs text-[#A8958B]">{{ $tasks->count() }} فعال</span>
      </div>
      @forelse($tasks as $task)
        <x-task-row :task="$task" />
      @empty
        <div class="cal-day-empty">
          <x-icon name="check-circle" class="w-8 h-8 text-[#D4C4B5] mx-auto mb-2" />
          <p class="text-sm text-[#A8958B]">وظیفه‌ای برای این روز نیست.</p>
          <button type="button" @click="openTaskCreate(@js($dateStr))"
                  class="text-xs text-[#C47D5A] font-medium mt-2 hover:underline">همین حالا اضافه کن</button>
        </div>
      @endforelse
    </section>

    <section class="card-flat lg:col-span-2 !p-4 sm:!p-5">
      <div class="flex items-center justify-between mb-3">
        <h3 class="section-label">برنامه</h3>
        <span class="text-xs text-[#A8958B]">{{ $schedule->count() }} مورد</span>
      </div>
      @forelse($schedule as $item)
        @if($item['type'] === 'event' && isset($item['event']))
          @php
            $event = $item['event'];
            $eventData = [
                'id' => $event->id,
                'title' => $event->title,
                'location' => $event->location,
                'start_date' => $event->starts_at->toDateString(),
                'start_time' => $event->starts_at->format('H:i'),
                'end_date' => $event->ends_at?->toDateString(),
                'end_time' => $event->ends_at?->format('H:i'),
                'life_area_id' => $event->life_area_id,
                'recurrence' => $event->recurrence_rule ? (json_decode($event->recurrence_rule, true)['type'] ?? 'none') : 'none',
                'status' => $event->status->value,
            ];
          @endphp
          <button type="button"
                  @click="window.dispatchEvent(new CustomEvent('ace:open-event-edit', { detail: @js($eventData) }))"
                  class="cal-day-schedule-item cal-day-schedule-item--event w-full text-start">
            <span class="cal-day-schedule-time">{{ $item['time'] }}</span>
            <div class="min-w-0 flex-1">
              <p class="text-sm font-medium text-[#3D3229] truncate">{{ $item['title'] }}</p>
              @if($item['meta'])
                <p class="text-xs text-[#A8958B] truncate">{{ $item['meta'] }}</p>
              @endif
            </div>
            <x-event-status-badge :status="$event->status" class="shrink-0" />
          </button>
        @else
          <div class="cal-day-schedule-item cal-day-schedule-item--block">
            <span class="cal-day-schedule-time">{{ $item['time'] }}</span>
            <div class="min-w-0 flex-1">
              <p class="text-sm font-medium text-[#3D3229] truncate">{{ $item['title'] }}</p>
              <p class="text-xs text-[#A8958B]">تا {{ $item['meta'] }}</p>
            </div>
            <span class="text-[10px] font-medium text-[#6B9BD1] bg-[#E8F0FE] px-2 py-0.5 rounded-full shrink-0">بازه</span>
          </div>
        @endif
      @empty
        <div class="cal-day-empty py-6">
          <x-icon name="calendar" class="w-8 h-8 text-[#D4C4B5] mx-auto mb-2" />
          <p class="text-sm text-[#A8958B]">چیزی برنامه‌ریزی نشده.</p>
          <button type="button" @click="openEventCreate(@js($dateStr))"
                  class="text-xs text-[#C47D5A] font-medium mt-2 hover:underline">افزودن رویداد</button>
        </div>
      @endforelse
    </section>
  </div>
</div>
