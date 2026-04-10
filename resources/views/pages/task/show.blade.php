@extends('components.layouts.authenticated-layout')

@section('content')

<div class="mb-4">
    <x-link href="{{ route('tasks.index') }}" class="btn btn-outline-secondary" label="Back to Tasks" />
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <!-- Title and Status -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-semibold">{{ $task->title }}</h2>
            <span class="badge rounded-pill 
                @if($task->status === 'completed') bg-success
                @elseif($task->status === 'pending') bg-warning text-dark
                @elseif($task->status === 'non_compliant') bg-danger
                @else bg-secondary
                @endif
                fs-7 px-3 py-1 status-badge">
                {{ $task->status_label ?? ucfirst($task->status) }}
            </span>
        </div>

        <!-- Description -->
        <p class="text-secondary mb-3">{{ $task->description }}</p>

        <!-- Task Details -->
        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item"><strong>Due Date:</strong> {{ $task->due_date?->format('d/m/Y') ?? '-' }}</li>
            <li class="list-group-item"><strong>Assigned To:</strong> {{ $task->assignedUser?->name ?? '-' }}</li>
            <li class="list-group-item">
                <strong>Priority:</strong> 
                <span class="badge 
                    @if(strtolower($task->priority) === 'high') bg-danger
                    @elseif(strtolower($task->priority) === 'medium') bg-warning text-dark
                    @else bg-success
                    @endif
                ">
                    {{ ucfirst($task->priority_label ?? $task->priority) }}
                </span>
            </li>
            <li class="list-group-item corrective-note" @if(!$task->corrective_action || $task->status !== 'non_compliant') style="display:none;" @endif>
                <strong>Corrective Action:</strong> 
                <span class="corrective-text">{{ $task->corrective_action }}</span>
            </li>
        </ul>

        <!-- Actions -->
        <div class="d-flex gap-2 mt-3">
           

            @can('delete', $task)
            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                @csrf
                @method('DELETE')
                 <x-primary-button 
                    type="submit" 
                    variant="btn btn-outline-danger" 
                    onclick="return confirm('Are you sure?')"
                >
                    Delete Task
                </x-primary-button>
            </form>
            @endcan
        </div>

        @can('viewStatusUpdates', $task)
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Status Update History</h5>
            </div>
            <ul class="list-group list-group-flush">
                @forelse($statusUpdates as $update)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $update['causer_name'] }}</strong> changed status 
                            <span class="badge bg-secondary">{{ $update['old_status'] ?? '—' }}</span> 
                            → 
                            <span class="badge 
                                @if($update['new_status']=='completed') bg-success
                                @elseif($update['new_status']=='pending') bg-warning text-dark
                                @elseif($update['new_status']=='non_compliant') bg-danger
                                @else bg-secondary
                                @endif
                            ">
                                {{ $update['new_status'] }}
                            </span>
                        </div>
                        <small class="text-muted">{{ $update['created_at'] }}</small>
                    </li>
                @empty
                    <li class="list-group-item text-center text-muted">No status updates yet.</li>
                @endforelse
            </ul>
        </div>
        @endcan
    </div>
</div>



@endsection