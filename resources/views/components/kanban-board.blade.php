@props(['tasks', 'compact' => false])

<div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0 pb-1"
     data-kanban-board
     x-data="kanbanBoard()">
    <div class="flex sm:grid sm:grid-cols-3 lg:grid-cols-5 gap-3 min-w-max sm:min-w-0 {{ $compact ? '' : 'sm:min-h-[280px]' }}">
        @foreach(\App\Domains\Tasks\Enums\KanbanColumn::ordered() as $column)
            <div class="w-[78vw] max-w-[320px] sm:w-auto sm:max-w-none shrink-0 sm:shrink min-w-0 flex flex-col">
                <div class="flex items-center gap-2 mb-2 px-1">
                    <span class="section-label truncate">{{ $column->label() }}</span>
                    <span class="text-xs text-[#A8958B]">{{ ($tasks->get($column->value, collect()))->count() }}</span>
                </div>
                <div class="flex-1 space-y-2 p-2 bg-[#F3EDE4]/60 rounded-2xl border border-[#EDE5DA]/80 min-h-[120px] sm:min-h-[160px]"
                     @dragover.prevent @drop="drop($event, '{{ $column->value }}')">
                    @foreach($tasks->get($column->value, collect()) as $task)
                        @php
                            $taskData = [
                                'id' => $task->id,
                                'title' => $task->title,
                                'description' => $task->description,
                                'priority' => $task->priority->value,
                                'status' => $task->status->value,
                                'life_area_id' => $task->life_area_id,
                                'goal_id' => $task->goal_id,
                                'due_date' => $task->due_date?->toDateString(),
                                'estimated_minutes' => $task->estimated_minutes,
                                'scheduled_time' => $task->scheduled_time ? substr($task->scheduled_time, 0, 5) : null,
                                'completed' => $task->isCompleted(),
                            ];
                        @endphp
                        <div class="card-flat p-2.5 hover:shadow-md transition-shadow {{ $compact ? 'text-xs' : '' }}">
                            <div class="flex items-start gap-2">
                                @if(!$task->isCompleted())
                                    <form method="POST" action="{{ route('tasks.complete', $task) }}" class="flex-shrink-0 mt-0.5">@csrf
                                        <button type="submit" class="w-4 h-4 rounded-full border-2 border-[#D4C4B5] hover:border-[#7BAE7F] hover:bg-[#7BAE7F]/20"></button>
                                    </form>
                                @else
                                    <span class="w-4 h-4 rounded-full bg-[#7BAE7F] flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <x-icon name="check" class="w-2.5 h-2.5 text-white" />
                                    </span>
                                @endif
                                <div class="flex-1 min-w-0 cursor-grab active:cursor-grabbing touch-manipulation"
                                     draggable="true"
                                     @dragstart="dragStart({{ $task->id }})"
                                     @click="openTask(@js($taskData))">
                                    <p class="text-sm font-medium text-[#3D3229] mb-1 line-clamp-2">{{ $task->title }}</p>
                                    <div class="flex flex-wrap items-center gap-1">
                                        <x-priority-badge :priority="$task->priority" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>

@once
<script>
function kanbanBoard() {
    return {
        draggedId: null,
        init() {
            const refresh = () => {
                if (document.querySelector('[data-kanban-board]')) {
                    if (window.aceReload) window.aceReload();
                    else window.location.reload();
                }
            };
            window.addEventListener('ace:task-saved', refresh);
            window.addEventListener('ace:task-completed', refresh);
            window.addEventListener('ace:task-deleted', refresh);
        },
        dragStart(id) { this.draggedId = id; },
        openTask(task) {
            window.dispatchEvent(new CustomEvent('ace:open-task-edit', { detail: task }));
        },
        async drop(e, column) {
            if (!this.draggedId) return;
            if (window.aceSetLoading) window.aceSetLoading(1);
            try {
                await fetch(`/board/${this.draggedId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        Accept: 'application/json',
                    },
                    body: JSON.stringify({ kanban_column: column }),
                });
                if (window.aceReload) window.aceReload();
                else location.reload();
            } catch {
                if (window.aceSetLoading) window.aceSetLoading(-1);
            }
        },
    };
}
</script>
@endonce
