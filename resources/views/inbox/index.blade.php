@extends('layouts.app')

@section('title', 'صندوق ورودی — '.config('app.name'))

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold">صندوق ورودی</h1>
    <p class="text-sm text-zinc-500 mt-1">ثبت ← شفاف‌سازی ← سازماندهی ← مرور ← اجرا</p>
</div>
<div class="card mb-4">
    <form method="POST" action="{{ route('inbox.quick') }}" class="flex gap-2">
        @csrf
        <input type="text" name="body" placeholder="چیزی ثبت کنید..." class="input flex-1" required>
        <button type="submit" class="btn-primary">ثبت</button>
    </form>
</div>
<div class="space-y-2">
    @forelse($items as $item)
        <div class="card flex items-center justify-between {{ $item->isProcessed() ? 'opacity-50' : '' }}">
            <p class="text-sm flex-1">{{ $item->body }}</p>
            <div class="flex gap-2 ms-4">
                @if(!$item->isProcessed())
                    <form method="POST" action="{{ route('inbox.convert-task', $item) }}">@csrf<button class="btn-secondary text-xs">← وظیفه</button></form>
                @endif
                <form method="POST" action="{{ route('inbox.destroy', $item) }}">@csrf @method('DELETE')<button class="text-xs text-red-500">حذف</button></form>
            </div>
        </div>
    @empty
        <div class="card text-center py-12 text-zinc-400">صندوق خالی است. عالی!</div>
    @endforelse
    {{ $items->links() }}
</div>
@endsection
