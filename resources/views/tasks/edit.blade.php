@extends('layouts.app')
@section('title', 'ویرایش وظیفه — '.config('app.name'))
@section('content')
@php
    $statusLabels = [
        'pending' => 'در انتظار',
        'in_progress' => 'در حال انجام',
        'completed' => 'انجام‌شده',
        'cancelled' => 'لغو شده',
        'delayed' => 'به تعویق افتاده',
    ];
@endphp
<h1 class="page-title mb-6">ویرایش وظیفه</h1>
<div class="card">
    <form method="POST" action="{{ route('tasks.update', $task) }}" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium text-[#6B5B4F] mb-1">عنوان</label>
            <input type="text" name="title" value="{{ old('title', $task->title) }}" class="input" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-[#6B5B4F] mb-1">توضیحات</label>
            <textarea name="description" class="input min-h-20">{{ old('description', $task->description) }}</textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-[#6B5B4F] mb-1">اولویت</label>
                <select name="priority" class="input">
                    @foreach([1,2,3] as $p)<option value="{{ $p }}" @selected($task->priority->value === $p)>P{{ $p }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#6B5B4F] mb-1">وضعیت</label>
                <select name="status" class="input">
                    @foreach(['pending','in_progress','completed','cancelled','delayed'] as $s)
                        <option value="{{ $s }}" @selected($task->status->value === $s)>{{ $statusLabels[$s] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-[#6B5B4F] mb-1">حوزه زندگی</label>
                <select name="life_area_id" class="input">
                    <option value="">هیچ‌کدام</option>
                    @foreach($lifeAreas as $area)<option value="{{ $area->id }}" @selected($task->life_area_id == $area->id)>{{ $area->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#6B5B4F] mb-1">هدف</label>
                <select name="goal_id" class="input">
                    <option value="">هیچ‌کدام</option>
                    @foreach($goals as $goal)<option value="{{ $goal->id }}" @selected($task->goal_id == $goal->id)>{{ $goal->title }}</option>@endforeach
                </select>
            </div>
        </div>
        <x-date-input name="due_date" label="موعد" :value="$task->due_date?->toDateString()" />
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-[#6B5B4F] mb-1">زمان شروع</label>
                <input type="time" name="scheduled_time" value="{{ old('scheduled_time', $task->scheduled_time ? substr($task->scheduled_time, 0, 5) : '') }}" class="input">
                <p class="text-[10px] text-[#A8958B] mt-1">در این زمان به‌صورت خودکار روی بورد شروع می‌شود؛ در صورت از دست رفتن به فردا منتقل می‌شود.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#6B5B4F] mb-1">دقیقه تخمینی</label>
                <input type="number" name="estimated_minutes" value="{{ old('estimated_minutes', $task->estimated_minutes) }}" min="1" class="input">
            </div>
        </div>
        <div class="flex flex-wrap gap-2 pt-2 border-t border-[#EDE5DA]">
            <button type="submit" class="btn-primary">ذخیره</button>
            <a href="{{ route('tasks.index') }}" class="btn-secondary">انصراف</a>
        </div>
    </form>
    <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-[#EDE5DA]">
        @if(!$task->isCompleted())
            <form method="POST" action="{{ route('tasks.start', $task) }}">@csrf<button type="submit" class="btn-secondary">همین حالا شروع کن</button></form>
            <form method="POST" action="{{ route('tasks.time-block', $task) }}">@csrf<button type="submit" class="btn-secondary">زمان‌بندی بلوک زمانی</button></form>
        @endif
        <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="ms-auto" onsubmit="return confirm('این وظیفه حذف شود؟')">@csrf @method('DELETE')
            <button type="submit" class="btn-ghost text-[#E05D44]">حذف وظیفه</button>
        </form>
    </div>
</div>
@endsection
