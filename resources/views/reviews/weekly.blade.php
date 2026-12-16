@extends('layouts.app')

@section('title', 'مرور هفتگی — '.config('app.name'))

@section('content')
<h1 class="text-2xl font-semibold mb-2">مرور هفتگی</h1>
<p class="text-sm text-zinc-500 mb-6">هفتهٔ {{ app(\App\Shared\Calendar\JalaliDateService::class)->gregorianFa($weekStart, 'j F Y') }}</p>

<div class="grid sm:grid-cols-4 gap-3 mb-6">
    <div class="card text-center"><p class="text-2xl font-semibold">{{ $summary['unprocessed_inbox'] }}</p><p class="text-xs text-zinc-500">موارد صندوق</p></div>
    <div class="card text-center"><p class="text-2xl font-semibold">{{ $summary['active_goals'] }}</p><p class="text-xs text-zinc-500">اهداف</p></div>
    <div class="card text-center"><p class="text-2xl font-semibold">{{ $summary['active_tasks'] }}</p><p class="text-xs text-[#A8958B]">وظایف فعال</p></div>
    <div class="card text-center"><p class="text-2xl font-semibold">{{ $summary['habits_count'] }}</p><p class="text-xs text-zinc-500">عادت‌ها</p></div>
</div>

<div class="card max-w-2xl">
    <form method="POST" action="{{ route('reviews.weekly.save') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="week_start" value="{{ $weekStart->toDateString() }}">
        @foreach(['inbox_notes'=>'مرور صندوق ورودی','goal_notes'=>'مرور اهداف','project_notes'=>'مرور پروژه‌ها','habit_notes'=>'مرور عادت‌ها','wins'=>'پیروزی‌ها','problems'=>'مشکلات','improvements'=>'بهبودها'] as $key => $label)
            <div><label class="block text-sm font-medium mb-1">{{ $label }}</label>
                <textarea name="content[{{ $key }}]" class="input min-h-16">{{ $review->content[$key] ?? '' }}</textarea>
            </div>
        @endforeach
        <button type="submit" class="btn-primary">ذخیره مرور</button>
    </form>
</div>
@endsection
