@extends('layouts.app')
@section('title', 'افزودن حوزه زندگی — '.config('app.name'))
@section('content')
<h1 class="page-title mb-6">افزودن حوزه زندگی</h1>
<div class="card">
    <form method="POST" action="{{ route('life-areas.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-[#6B5B4F] mb-1">نام</label>
            <input type="text" name="name" class="input" placeholder="مثلاً خلاقیت، مالی..." required>
        </div>
        <div>
            <label class="block text-sm font-medium text-[#6B5B4F] mb-1">رنگ</label>
            <div class="flex gap-2 items-center">
                <input type="color" name="color" value="#C47D5A" class="w-12 h-10 rounded-lg border-0 cursor-pointer">
                <span class="text-xs text-[#A8958B]">رنگی برای این حوزه انتخاب کنید</span>
            </div>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary">ایجاد</button>
            <a href="{{ route('life-areas.index') }}" class="btn-secondary">انصراف</a>
        </div>
    </form>
</div>
@endsection
