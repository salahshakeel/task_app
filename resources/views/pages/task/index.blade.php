@extends('components.layouts.authenticated-layout')

@section('content')

@if(session()->has('message') && session()->has('type'))
    <x-flash-message 
        :type="session('type')" 
        :message="session('message')" 
    />
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-semibold">Tasks</h2>
    @can('create', App\Models\Task::class)
    <div class="d-flex gap-2">
        <x-primary-button 
            type="button"
            data-bs-toggle="modal" 
            data-bs-target="#createTaskModal"
        >
            Create Task
        </x-primary-button>
    </div>
    @endcan
</div>

<div class="card mb-4 p-3">
    <form method="GET" action="{{ route('tasks.index') }}" class="row g-3 align-items-end">

        <x-select 
            label="Status" 
            name="status" 
            :options="['pending' => 'Pending', 'non_compliant' => 'Non Compliant', 'completed' => 'Completed']" 
            :selected="request('status')"
            placeholder="All"
            div_class="col-md-3"
        />

       @if(auth()->user()->isManager()) 
             <x-input 
                label="Assigned User" 
                name="assigned_user" 
                type="text"
                :value="request('assigned_user')"
                placeholder="Search by name"
                div_class="col-md-3"
            />
        @endif

        <x-select 
            label="Due" 
            name="due" 
            :options="['today' => 'Today', 'overdue' => 'Overdue']" 
            :selected="request('due')"
            placeholder="All"
            div_class="col-md-3"
        />

        {{-- Submit Button --}}
        <div class="{{ auth()->user()->isManager() ? 'col-md-3 ' : 'col-md-2 ' }} ms-auto">
            <x-primary-button type="submit" >Filter</x-primary-button>
        </div>
    </form>
</div>

{{-- Task List --}}
<div class="list-group">
    @forelse($tasks as $task)
        <x-task-card :task="$task" :users="$users" />
    @empty
        <div class="alert alert-secondary text-center">
            No tasks found.
        </div>
    @endforelse
</div>

{{-- Pagination --}}
<div class="mt-4">
    {{ $tasks->links('pagination::bootstrap-5') }}
</div>

<x-modal id="createTaskModal" title="Create Task">
    <x-task-form :action="route('tasks.store')" :users="$users" />
</x-modal>

@foreach($tasks as $task)
    <x-modal id="editTask{{ $task->id }}" title="Edit Task">
        <x-task-form 
            :action="route('tasks.update', $task->id)" 
            method="PUT"
            :task="$task"
            :users="$users"
        />
    </x-modal>
@endforeach



@if ($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());

    let taskId = "{{ old('task_id') }}";
    let modalEl;

    if (taskId) {
        modalEl = document.getElementById("editTask" + taskId);
    } else {
        modalEl = document.getElementById("createTaskModal");
    }

    if (modalEl) {
        let modal = new bootstrap.Modal(modalEl);
        modal.show();
    }

    let firstError = modalEl?.querySelector('.is-invalid');
    if (firstError) {
        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});
</script>
@endif



@endsection