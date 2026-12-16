<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@auth
@php
    $wide = request()->routeIs('board.*', 'tasks.*', 'planner.*', 'calendar.*', 'settings.*', 'habits.*', 'goals.*', 'events.*');
    $nav = [
        ['route' => 'planner.today', 'label' => 'امروز', 'icon' => 'sun', 'match' => 'planner.*'],
        ['route' => 'inbox.index', 'label' => 'صندوق ورودی', 'icon' => 'inbox', 'match' => 'inbox.*', 'badge' => auth()->user()->inboxItems()->unprocessed()->count()],
        ['route' => 'tasks.index', 'label' => 'وظایف', 'icon' => 'check-circle', 'match' => 'tasks.*'],
        ['route' => 'board.index', 'label' => 'بورد', 'icon' => 'board', 'match' => 'board.*'],
        ['route' => 'habits.index', 'label' => 'عادت‌ها', 'icon' => 'leaf', 'match' => 'habits.*'],
        ['route' => 'calendar.index', 'label' => 'تقویم', 'icon' => 'calendar', 'match' => 'calendar.*'],
    ];
    $mobileNav = [
        ['route' => 'planner.today', 'label' => 'امروز', 'icon' => 'sun', 'match' => 'planner.*'],
        ['route' => 'tasks.index', 'label' => 'وظایف', 'icon' => 'check-circle', 'match' => 'tasks.*'],
        ['route' => 'calendar.index', 'label' => 'تقویم', 'icon' => 'calendar', 'match' => 'calendar.*'],
        ['route' => 'habits.index', 'label' => 'عادت‌ها', 'icon' => 'leaf', 'match' => 'habits.*'],
    ];
    $mobileMore = [
        ['route' => 'inbox.index', 'label' => 'صندوق ورودی', 'icon' => 'inbox', 'match' => 'inbox.*'],
        ['route' => 'board.index', 'label' => 'بورد', 'icon' => 'board', 'match' => 'board.*'],
        ['route' => 'goals.index', 'label' => 'اهداف', 'icon' => 'target', 'match' => 'goals.*'],
        ['route' => 'journal.index', 'label' => 'ژورنال', 'icon' => 'leaf', 'match' => 'journal.*'],
        ['route' => 'events.index', 'label' => 'رویدادها', 'icon' => 'calendar', 'match' => 'events.*'],
        ['route' => 'statistics.index', 'label' => 'آمار', 'icon' => 'bolt', 'match' => 'statistics.*'],
        ['route' => 'focus.index', 'label' => 'تمرکز', 'icon' => 'play', 'match' => 'focus.*'],
        ['route' => 'settings.index', 'label' => 'تنظیمات', 'icon' => 'cog', 'match' => 'settings.*'],
    ];
@endphp
<div class="flex min-h-screen ace-shell" x-data="appShell">
    <aside class="hidden lg:flex w-60 flex-col min-h-screen sticky top-0 self-start bg-white border-s border-[#EDE5DA] p-4 shrink-0">
        <a href="{{ route('planner.today') }}" class="flex items-center gap-2 px-2 mb-6">
            <div class="w-8 h-8 rounded-xl bg-[#C47D5A] flex items-center justify-center">
                <span class="text-white font-bold text-sm">A</span>
            </div>
            <span class="font-semibold text-[#3D3229]">{{ config('app.name') }}</span>
        </a>
        <nav class="flex-1 space-y-1">
            @foreach($nav as $item)
                <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['match']) ? 'nav-link-active' : 'nav-link' }}">
                    <x-icon :name="$item['icon']" class="w-4 h-4" />
                    {{ $item['label'] }}
                    @if(!empty($item['badge']) && $item['badge'] > 0)
                        <span class="ms-auto text-xs bg-[#C47D5A] text-white px-1.5 py-0.5 rounded-full">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach
            <a href="{{ route('goals.index') }}" class="{{ request()->routeIs('goals.*') ? 'nav-link-active' : 'nav-link' }}"><x-icon name="target" class="w-4 h-4" /> اهداف</a>
            <a href="{{ route('journal.index') }}" class="{{ request()->routeIs('journal.*') ? 'nav-link-active' : 'nav-link' }}"><x-icon name="leaf" class="w-4 h-4" /> ژورنال</a>
            <a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.*') ? 'nav-link-active' : 'nav-link' }}"><x-icon name="calendar" class="w-4 h-4" /> رویدادها</a>
            <a href="{{ route('statistics.index') }}" class="{{ request()->routeIs('statistics.*') ? 'nav-link-active' : 'nav-link' }}"><x-icon name="bolt" class="w-4 h-4" /> آمار</a>
        </nav>
        <div class="mt-auto pt-4 border-t border-[#EDE5DA] space-y-1">
            <a href="{{ route('focus.index') }}" class="nav-link"><x-icon name="play" class="w-4 h-4" /> تمرکز</a>
            <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'nav-link-active' : 'nav-link' }}"><x-icon name="cog" class="w-4 h-4" /> تنظیمات</a>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="nav-link w-full text-start">خروج</button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto min-w-0">
        <div class="{{ $wide ? 'max-w-7xl' : 'max-w-5xl' }} mx-auto px-4 py-5 sm:py-6 lg:py-8 lg:px-8 fade-in">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 text-sm bg-[#E8F5E9] text-[#2E7D32] rounded-xl border border-[#C8E6C9]">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 px-4 py-3 text-sm bg-[#FEE8E4] text-[#C0392B] rounded-xl border border-[#F5C4BC]">{{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </main>

    {{-- Mobile bottom nav --}}
    <nav class="ace-mobile-nav lg:hidden fixed bottom-0 inset-x-0 z-40">
        <div class="flex justify-around items-stretch px-1 pt-1.5">
        @foreach($mobileNav as $item)
            @php $active = request()->routeIs($item['match']); @endphp
            <a href="{{ route($item['route']) }}"
               class="ace-mobile-nav__item {{ $active ? 'ace-mobile-nav__item--active' : '' }}">
                <x-icon :name="$item['icon']" class="w-5 h-5 shrink-0" />
                <span class="truncate">{{ $item['label'] }}</span>
            </a>
        @endforeach
        <button type="button" @click="fabMenu = false; mobileMoreOpen = true"
                class="ace-mobile-nav__item {{ collect($mobileMore)->contains(fn ($i) => request()->routeIs($i['match'])) ? 'ace-mobile-nav__item--active' : '' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            <span>بیشتر</span>
        </button>
        </div>
    </nav>

    {{-- Mobile more menu --}}
    <div x-show="mobileMoreOpen" x-cloak class="lg:hidden fixed inset-0 z-[70]" @keydown.escape.window="mobileMoreOpen = false">
        <div class="absolute inset-0 bg-[#3D3229]/40 backdrop-blur-[2px]" @click="mobileMoreOpen = false"></div>
        <div class="ace-mobile-sheet absolute bottom-0 inset-x-0"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0">
            <div class="ace-mobile-sheet__handle" aria-hidden="true"></div>
            <div class="flex items-center justify-between mb-4 px-1">
                <h3 class="font-semibold text-[#3D3229]">بیشتر</h3>
                <button type="button" @click="mobileMoreOpen = false" class="btn-ghost p-2 -me-1" aria-label="بستن">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="grid grid-cols-4 gap-2 sm:gap-3">
                @foreach($mobileMore as $item)
                    <a href="{{ route($item['route']) }}" @click="mobileMoreOpen = false"
                       class="ace-mobile-more__item {{ request()->routeIs($item['match']) ? 'ace-mobile-more__item--active' : '' }}">
                        <x-icon :name="$item['icon']" class="w-5 h-5" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-5 pt-4 border-t border-[#EDE5DA]">@csrf
                <button type="submit" class="w-full text-sm text-[#A8958B] py-2.5 rounded-xl hover:bg-[#FAF7F2]">خروج</button>
            </form>
        </div>
    </div>

    {{-- FAB menu --}}
    <div x-show="fabVisible" x-cloak class="ace-fab fixed z-40 flex flex-col items-end gap-2">
        <div x-show="fabMenu" x-cloak x-transition @click.outside="fabMenu = false" class="flex flex-col gap-2 mb-1">
            <button @click="openTaskCreate(); fabMenu = false" class="flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-[#EDE5DA] shadow-md text-sm font-medium text-[#3D3229] hover:bg-[#FAF7F2]">
                <x-icon name="check-circle" class="w-4 h-4 text-[#C47D5A]" /> افزودن وظیفه
            </button>
            <button @click="openCapture(); fabMenu = false" class="flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-[#EDE5DA] shadow-md text-sm font-medium text-[#3D3229] hover:bg-[#FAF7F2]">
                <x-icon name="inbox" class="w-4 h-4 text-[#C47D5A]" /> ثبت سریع
            </button>
        </div>
        <button @click="fabMenu = !fabMenu"
                class="w-14 h-14 rounded-full bg-[#C47D5A] text-white shadow-lg shadow-[#C47D5A]/30 flex items-center justify-center hover:bg-[#A86545] active:scale-95 transition-all"
                :class="fabMenu && 'rotate-45'"
                aria-label="افزودن">
            <x-icon name="plus" class="w-6 h-6" />
        </button>
    </div>

    {{-- Quick capture modal --}}
    <x-modal show="open" close="requestCloseCapture()">
        <h3 class="font-medium text-[#3D3229] mb-1">ثبت سریع</h3>
        <p class="text-xs text-[#A8958B] mb-3">هر چیزی که به ذهنت می‌رسه — بعداً از صندوق ورودی پردازشش کن</p>
        <textarea x-model="body" @keydown.meta.enter="submitCapture()" @keydown.ctrl.enter="submitCapture()" class="input min-h-24" placeholder="چی تو ذهنته؟" autofocus></textarea>
        <x-slot:footer>
            <div class="flex justify-end gap-2">
                <button type="button" @click="requestCloseCapture()" class="btn-secondary">انصراف</button>
                <button type="button" @click="submitCapture()" class="btn-primary" :disabled="captureSaving">
                    <span x-show="!captureSaving">ثبت</span>
                    <span x-show="captureSaving" x-cloak class="inline-flex items-center gap-2"><x-spinner size="sm" /> در حال ثبت…</span>
                </button>
            </div>
        </x-slot:footer>
    </x-modal>

    {{-- Create / edit task modal --}}
    <x-modal show="taskOpen" wide compact close="requestCloseTask()">
        <h3 class="font-semibold text-base text-[#3D3229] mb-0.5" x-text="taskEditId ? 'ویرایش وظیفه' : 'وظیفه جدید'">وظیفه جدید</h3>
        <p class="text-xs text-[#A8958B] mb-4" x-text="taskEditId ? 'جزئیات را به‌روز کن' : 'به روزت اضافه کن'"></p>
        <form id="ace-task-form" x-ref="taskForm" @submit.prevent="submitTask($event)" class="space-y-4">
            @csrf
            <x-task-form-fields compact :dueDate="today()->toDateString()" />
            <div x-show="taskEditId" x-cloak>
                <x-chip-select name="status" label="وضعیت" value="pending" :options="[
                    ['value' => 'pending', 'label' => 'در انتظار', 'active' => 'bg-[#F5F0EB] text-[#8B7355] border-[#E8DDD4]'],
                    ['value' => 'in_progress', 'label' => 'در حال انجام', 'active' => 'bg-[#E8F0FE] text-[#1A56DB] border-[#BBDEFB]'],
                    ['value' => 'completed', 'label' => 'انجام‌شده', 'active' => 'bg-[#E8F5E9] text-[#2E7D32] border-[#C8E6C9]'],
                    ['value' => 'cancelled', 'label' => 'لغو شده', 'active' => 'bg-stone-50 text-stone-500 border-stone-200'],
                    ['value' => 'delayed', 'label' => 'معلق', 'active' => 'bg-amber-50 text-amber-700 border-amber-200'],
                ]" />
            </div>
        </form>
        <x-slot:footer>
            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                <button type="button" x-show="taskEditId" x-cloak @click="deleteTask()" :disabled="taskSaving || taskDeleting"
                        class="btn-ghost text-sm text-[#E05D44] hover:bg-[#FEE8E4] px-3 w-full sm:w-auto justify-center">
                    <span x-show="!taskDeleting">حذف وظیفه</span>
                    <span x-show="taskDeleting" x-cloak class="inline-flex items-center gap-2"><x-spinner size="sm" /> در حال حذف…</span>
                </button>
                <div class="flex gap-2 sm:ms-auto w-full sm:w-auto">
                    <button type="button" @click="requestCloseTask()" class="btn-secondary flex-1 sm:flex-none">انصراف</button>
                    <button type="submit" form="ace-task-form" class="btn-primary flex-1 sm:flex-none" :disabled="taskSaving || taskDeleting">
                        <span x-show="!taskSaving" x-text="taskEditId ? 'ذخیره تغییرات' : 'ایجاد وظیفه'"></span>
                        <span x-show="taskSaving" x-cloak class="inline-flex items-center gap-2"><x-spinner size="sm" /> در حال ذخیره…</span>
                    </button>
                </div>
            </div>
        </x-slot:footer>
    </x-modal>

    {{-- Create / edit habit modal --}}
    <x-modal show="habitOpen" wide compact close="requestCloseHabit()">
        <h3 class="font-semibold text-base text-[#3D3229] mb-0.5" x-text="habitEditId ? 'ویرایش عادت' : 'عادت جدید'">عادت جدید</h3>
        <p class="text-xs text-[#A8958B] mb-4" x-text="habitEditId ? 'عادتت را به‌روز کن' : 'یک روتین جدید بساز'"></p>
        <form id="ace-habit-form" x-ref="habitForm" @submit.prevent="submitHabit($event)" class="space-y-4">
            @csrf
            <x-habit-form-fields compact />
        </form>
        <x-slot:footer>
            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                <button type="button" x-show="habitEditId" x-cloak @click="deleteHabit()" :disabled="habitSaving"
                        class="btn-ghost text-sm text-[#E05D44] hover:bg-[#FEE8E4] px-3 w-full sm:w-auto justify-center">حذف عادت</button>
                <div class="flex gap-2 sm:ms-auto w-full sm:w-auto">
                    <button type="button" @click="requestCloseHabit()" class="btn-secondary flex-1 sm:flex-none">انصراف</button>
                    <button type="submit" form="ace-habit-form" class="btn-primary flex-1 sm:flex-none" :disabled="habitSaving">
                        <span x-show="!habitSaving" x-text="habitEditId ? 'ذخیره تغییرات' : 'ایجاد عادت'"></span>
                        <span x-show="habitSaving" x-cloak class="inline-flex items-center gap-2"><x-spinner size="sm" /> در حال ذخیره…</span>
                    </button>
                </div>
            </div>
        </x-slot:footer>
    </x-modal>

    {{-- Create / edit goal modal --}}
    <x-modal show="goalOpen" wide compact close="requestCloseGoal()">
        <h3 class="font-semibold text-base text-[#3D3229] mb-0.5" x-text="goalEditId ? 'ویرایش هدف' : 'هدف جدید'">هدف جدید</h3>
        <p class="text-xs text-[#A8958B] mb-4" x-text="goalEditId ? 'هدفت را به‌روز کن' : 'یک هدف معنادار تعیین کن'"></p>
        <form id="ace-goal-form" x-ref="goalForm" @submit.prevent="submitGoal($event)" class="space-y-4">
            @csrf
            <x-goal-form-fields compact />
        </form>
        <x-slot:footer>
            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                <button type="button" x-show="goalEditId" x-cloak @click="deleteGoal()" :disabled="goalSaving || goalDeleting"
                        class="btn-ghost text-sm text-[#E05D44] hover:bg-[#FEE8E4] px-3 w-full sm:w-auto justify-center">
                    <span x-show="!goalDeleting">حذف هدف</span>
                    <span x-show="goalDeleting" x-cloak class="inline-flex items-center gap-2"><x-spinner size="sm" /> در حال حذف…</span>
                </button>
                <div class="flex gap-2 sm:ms-auto w-full sm:w-auto">
                    <button type="button" @click="requestCloseGoal()" class="btn-secondary flex-1 sm:flex-none">انصراف</button>
                    <button type="submit" form="ace-goal-form" class="btn-primary flex-1 sm:flex-none" :disabled="goalSaving || goalDeleting">
                        <span x-show="!goalSaving" x-text="goalEditId ? 'ذخیره تغییرات' : 'ایجاد هدف'"></span>
                        <span x-show="goalSaving" x-cloak class="inline-flex items-center gap-2"><x-spinner size="sm" /> در حال ذخیره…</span>
                    </button>
                </div>
            </div>
        </x-slot:footer>
    </x-modal>

    {{-- Create / edit event modal --}}
    <x-modal show="eventOpen" wide compact close="requestCloseEvent()">
        <h3 class="font-semibold text-base text-[#3D3229] mb-0.5" x-text="eventEditId ? 'ویرایش رویداد' : 'رویداد جدید'">رویداد جدید</h3>
        <p class="text-xs text-[#A8958B] mb-4" x-text="eventEditId ? 'جزئیات را به‌روز کن' : 'چیزی را در برنامه بگذار'"></p>
        <form id="ace-event-form" x-ref="eventForm" @submit.prevent="submitEvent($event)" class="space-y-4">
            @csrf
            <x-event-form-fields compact />
            <div x-show="eventEditId" x-cloak>
                <x-chip-select name="status" label="وضعیت" value="scheduled" :options="[
                    ['value' => 'scheduled', 'label' => 'برنامه‌ریزی‌شده', 'active' => 'bg-sky-50 text-sky-700 border-sky-200'],
                    ['value' => 'completed', 'label' => 'انجام‌شده', 'active' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                    ['value' => 'missed', 'label' => 'از دست رفته', 'active' => 'bg-red-50 text-red-700 border-red-200'],
                    ['value' => 'cancelled', 'label' => 'لغو شده', 'active' => 'bg-stone-50 text-stone-500 border-stone-200'],
                    ['value' => 'delayed', 'label' => 'به‌تعویق‌افتاده', 'active' => 'bg-amber-50 text-amber-700 border-amber-200'],
                ]" />
            </div>
        </form>
        <x-slot:footer>
            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                <button type="button" x-show="eventEditId" x-cloak @click="deleteEvent()" :disabled="eventSaving || eventDeleting"
                        class="btn-ghost text-sm text-[#E05D44] hover:bg-[#FEE8E4] px-3 w-full sm:w-auto justify-center">
                    <span x-show="!eventDeleting">حذف رویداد</span>
                    <span x-show="eventDeleting" x-cloak class="inline-flex items-center gap-2"><x-spinner size="sm" /> در حال حذف…</span>
                </button>
                <div class="flex gap-2 sm:ms-auto w-full sm:w-auto">
                    <button type="button" @click="requestCloseEvent()" class="btn-secondary flex-1 sm:flex-none">انصراف</button>
                    <button type="submit" form="ace-event-form" class="btn-primary flex-1 sm:flex-none" :disabled="eventSaving || eventDeleting">
                        <span x-show="!eventSaving" x-text="eventEditId ? 'ذخیره تغییرات' : 'ایجاد رویداد'"></span>
                        <span x-show="eventSaving" x-cloak class="inline-flex items-center gap-2"><x-spinner size="sm" /> در حال ذخیره…</span>
                    </button>
                </div>
            </div>
        </x-slot:footer>
    </x-modal>

    {{-- Global loader --}}
    <div x-show="loadingVisible" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="ace-loader-overlay fixed inset-0 z-[100] flex items-center justify-center bg-[#FAF7F2]/75 backdrop-blur-[4px] pointer-events-auto">
        <div class="ace-loader-card flex flex-col items-center gap-4 px-10 py-8 bg-white/95 rounded-3xl border border-[#EDE5DA] shadow-2xl shadow-[#3D3229]/12">
            <x-ace-loader />
            <div class="text-center">
                <p class="text-sm font-semibold text-[#3D3229]">Ace</p>
                <p class="text-xs text-[#A8958B] mt-0.5">در حال بارگذاری<span class="ace-loader-dots"><span>.</span><span>.</span><span>.</span></span></p>
            </div>
        </div>
    </div>

    {{-- Toast notifications --}}
    <div class="fixed top-4 inset-x-4 sm:inset-x-auto sm:end-6 sm:start-auto z-[70] flex flex-col gap-2 pointer-events-none">
        <template x-for="toast in toasts" :key="toast.id">
            <div class="toast-enter pointer-events-auto flex items-center gap-2 px-4 py-3 rounded-xl shadow-lg border text-sm font-medium max-w-sm ms-auto"
                 :class="toast.type === 'error' ? 'bg-[#FEE8E4] text-[#C0392B] border-[#F5C4BC]' : 'bg-white text-[#3D3229] border-[#EDE5DA]'">
                <span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0"
                      :class="toast.type === 'error' ? 'bg-[#F5C4BC]' : 'bg-[#E8F5E9]'">
                    <svg x-show="toast.type !== 'error'" class="w-3 h-3 text-[#2E7D32]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    <svg x-show="toast.type === 'error'" class="w-3 h-3 text-[#C0392B]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                </span>
                <span x-text="toast.message"></span>
            </div>
        </template>
    </div>
</div>
@else
    @yield('content')
@endauth
<style>[x-cloak]{display:none!important}</style>
</body>
</html>
