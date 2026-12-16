@extends('layouts.app')
@section('title', 'عادت جدید — '.config('app.name'))
@section('content')
<h1 class="page-title mb-6">عادت جدید</h1>
<div class="card">
    <form method="POST" action="{{ route('habits.store') }}" class="space-y-4" x-data="{ type: 'checkbox' }">
        @csrf
        <div>
            <label class="block text-sm font-medium text-[#6B5B4F] mb-1">عنوان</label>
            <input type="text" name="title" class="input" required>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-[#6B5B4F] mb-1">نوع</label>
                <select name="type" class="input" x-model="type">
                    <option value="checkbox">چک‌باکس (انجام‌شده / نشده)</option>
                    <option value="timer">تایمر (دقیقه در روز)</option>
                    <option value="counter">شمارنده (مثلاً ۵ لیوان، ۳۰ صفحه)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#6B5B4F] mb-1">رنگ</label>
                <input type="color" name="color" value="#7BAE7F" class="input h-10">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-[#6B5B4F] mb-1">تکرار هر (روز)</label>
                <input type="number" name="repeat_every" value="1" min="1" class="input">
            </div>
            <div>
                <x-date-input name="start_date" label="تاریخ شروع" :value="today()->toDateString()" />
            </div>
        </div>
        <div x-show="type === 'timer'" x-cloak class="p-4 bg-[#FAF7F2] rounded-xl space-y-3 border border-[#EDE5DA]">
            <div>
                <label class="block text-sm font-medium text-[#6B5B4F] mb-1">دقایق شروع در روز</label>
                <input type="number" name="target_minutes" value="5" min="1" class="input" placeholder="مثلاً ۵">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#6B5B4F] mb-1">افزایش روزانه (دقیقه)</label>
                <input type="number" name="daily_increment" value="0" min="0" class="input" placeholder="مثلاً ۵ برای +۵ دقیقه هر روز">
                <p class="text-[10px] text-[#A8958B] mt-1">برای هدف ثابت روزانه، ۰ بگذارید.</p>
            </div>
        </div>
        <div x-show="type === 'counter'" x-cloak class="p-4 bg-[#FAF7F2] rounded-xl space-y-3 border border-[#EDE5DA]">
            <div>
                <label class="block text-sm font-medium text-[#6B5B4F] mb-1">هدف شمارش روزانه</label>
                <input type="number" name="target_count" value="5" min="1" class="input" placeholder="مثلاً ۵ لیوان آب">
                <p class="text-[10px] text-[#A8958B] mt-1">با +۱ در صفحه امروز یا عادت‌ها پیشرفت را ثبت کنید.</p>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-[#6B5B4F] mb-1">حوزه زندگی</label>
            <select name="life_area_id" class="input">
                <option value="">هیچ‌کدام</option>
                @foreach($lifeAreas as $area)<option value="{{ $area->id }}">{{ $area->name }}</option>@endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary">ایجاد عادت</button>
            <a href="{{ route('habits.index') }}" class="btn-secondary">انصراف</a>
        </div>
    </form>
</div>
@endsection
