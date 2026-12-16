@extends('layouts.app')
@section('title', 'وظیفه جدید — '.config('app.name'))
@section('content')
<h1 class="page-title mb-6">وظیفه جدید</h1>
<div class="card">
    <form method="POST" action="{{ route('tasks.store') }}" class="space-y-4">
        @csrf
        <x-task-form-fields />
        <div class="flex gap-2 pt-2">
            <button type="submit" class="btn-primary">ایجاد وظیفه</button>
            <a href="{{ route('tasks.index') }}" class="btn-secondary">انصراف</a>
        </div>
    </form>
</div>
@endsection
