@extends('layouts.app')

@section('title', 'هدف جدید — '.config('app.name'))

@section('content')
<h1 class="text-2xl font-semibold mb-6">هدف جدید</h1>
<div class="card">
    <form method="POST" action="{{ route('goals.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">عنوان</label>
            <input type="text" name="title" class="input" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">چرا (انگیزه)</label>
            <textarea name="why" class="input min-h-20"></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">معیار موفقیت</label>
            <textarea name="success_criteria" class="input min-h-20"></textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">نوع</label>
                <select name="type" class="input">
                    <option value="annual">سالانه</option>
                    <option value="quarterly">فصلی (۹۰ روز)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">تاریخ هدف</label>
                <input type="date" name="target_date" class="input">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">حوزه زندگی</label>
            <select name="life_area_id" class="input">
                <option value="">هیچ‌کدام</option>
                @foreach($lifeAreas as $area)
                    <option value="{{ $area->id }}">{{ $area->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary">ایجاد هدف</button>
            <a href="{{ route('goals.index') }}" class="btn-secondary">انصراف</a>
        </div>
    </form>
</div>
@endsection
