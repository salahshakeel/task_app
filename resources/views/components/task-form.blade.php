@props([
    'action',
    'method' => 'POST',
    'task' => null,
    'users' => []
])

@php
    $isThisForm = old('task_id') == ($task->id ?? null) && $errors->any();

    $userOptions    = $users->pluck('name', 'id')->toArray();
    $priorityOptions = ['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'];
    $statusOptions   = ['pending' => 'Pending', 'completed' => 'Completed', 'non_compliant' => 'Non Compliant'];
@endphp

<form action="{{ $action }}" method="POST">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    @if($isThisForm && $errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($task)
        <input type="hidden" name="task_id" value="{{ $task->id }}">
    @endif

    <x-input
        label="Title"
        name="title"
        :value="$isThisForm ? old('title', $task->title ?? '') : ($task->title ?? '')"
        :useOld="false"
        :showError="$isThisForm"
    />

    <x-textarea
        label="Description"
        name="description"
        :value="$isThisForm ? old('description', $task->description ?? '') : ($task->description ?? '')"
        :showError="$isThisForm"
    />

    <x-input
        label="Due Date"
        name="due_date"
        type="date"
        :value="$isThisForm ? old('due_date', $task?->due_date?->format('Y-m-d') ?? '') : ($task?->due_date?->format('Y-m-d') ?? '')"
        :useOld="false"
        :showError="$isThisForm"
    />

    <x-select
        label="Assigned User"
        name="assigned_user"
        :options="$userOptions"
        :selected="$isThisForm ? old('assigned_user', $task->assigned_user ?? '') : ($task->assigned_user ?? '')"
        :showError="$isThisForm"
        placeholder="Select User"
    />

    <x-select
        label="Priority"
        name="priority"
        :options="$priorityOptions"
        :selected="$isThisForm ? old('priority', $task->priority ?? '') : ($task->priority ?? '')"
        :showError="$isThisForm"
    />

    <div class="d-flex gap-2">
        <x-primary-button type="submit">Save Task</x-primary-button>
        <x-secondary-button>Cancel</x-secondary-button>
    </div>
</form>