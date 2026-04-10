@props(['task','users' => []])

<div class="list-group-item list-group-item-action shadow-sm mb-3 
    {{ $task->is_overdue ? 'border-start border-4 border-danger bg-light' : '' }}">
    
    <div class="d-flex w-100 justify-content-between align-items-start">

        {{-- Task Info --}}
        <div class="ms-2 me-auto">
            <x-link 
                href="{{ route('tasks.show', $task->id) }}" 
                class="fw-bold fs-5 text-decoration-none" 
                label="{{ $task->title }}"
             />

            <p class="mb-1 text-secondary fs-6">{{ $task->description }}</p>

            <small class="{{ $task->is_overdue ? 'text-danger fw-semibold' : 'text-muted' }} fs-7">
                Due: <strong>{{ $task->due_date_formatted }}</strong>
                @if($task->is_overdue)
                    (Overdue)
                @elseif($task->due_date && $task->due_date->isToday())
                    (Today)
                @endif
                | Assigned to: <strong>{{ $task->assignedUser?->name ?? 'Unassigned' }}</strong>
                | Priority:  
                <strong class="@if($task->priority === 'low') text-success
                                @elseif($task->priority === 'medium') text-warning
                                @elseif($task->priority === 'high') text-danger
                                @else text-secondary
                                @endif">
                    {{ $task->priority_label }}
                </strong>
            </small>
        </div>

        {{-- Status Badge --}}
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

    {{-- Corrective Note for saved non-compliant tasks --}}
    <div class="mt-2 corrective-note" @if(!$task->corrective_action || $task->status !== 'non_compliant') style="display:none;" @endif>
        <small class="text-danger fs-7">
            <strong>Corrective Action:</strong> 
            <span class="corrective-text">{{ $task->corrective_action }}</span>
        </small>
    </div>

    {{-- Actions --}}
    <div class="mt-3 d-flex flex-wrap gap-2 justify-content-end align-items-center">

        @can('update', $task)

        <x-primary-button 
            type="button" 
            variant="btn btn-outline-primary btn-sm w-auto" 
            data-bs-toggle="modal" 
            data-bs-target="#editTask{{ $task->id }}"
        >
            Edit
        </x-primary-button>
        @endcan

        @can('delete', $task)
        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <x-primary-button 
                type="submit" 
                variant="outline-danger btn-sm"
                onclick="return confirm('Are you sure you want to delete this task?')">
                Delete
            </x-primary-button>
        </form>
        @endcan

        {{-- Status Update --}}
        @can('updateStatus', $task)
        <div class="task-status-wrapper mt-2 w-100" data-task="{{ $task->id }}">
            <div class="d-flex gap-2 align-items-center flex-wrap">
               
                <x-select 
                    name="status" 
                    :options="['completed' => 'Completed', 'non_compliant' => 'Non Compliant']" 
                    
                    class="form-select form-select-sm status-select"
                    style="max-width:200px"
                    label="Please select status"
                    disable_select=true
                />

                <x-primary-button 
                    type="button" 
                    variant="btn btn-success btn-sm save-status d-none mt-3 w-auto" 
                    class="save-status d-none mt-3" 
                 > 
                    Save 
                </x-primary-button>
                <span class="text-success small d-none status-success mt-2">Saved</span>
                <small class="text-danger mt-1 d-none error-msg fs-7 mt-2"></small>
            </div>

            {{-- Corrective Textarea (always hidden initially, JS toggles) --}}
            <div class="mt-2 corrective-wrapper d-none">
                <x-textarea
                    name="corrective_action"
                    class="form-control-sm corrective-action"
                    label="Corrective Action"
                    placeholder="Enter corrective action"
                    value="{{ $task->corrective_action }}"
                />
                <small class="text-danger mt-1 d-none error-msg fs-7"></small>
            </div>
        </div>
        @endcan

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.task-status-wrapper').forEach(wrapper => {
        const select = wrapper.querySelector('.status-select');
        const textarea = wrapper.querySelector('.corrective-action');
        const correctiveWrapper = wrapper.querySelector('.corrective-wrapper');
        const saveBtn = wrapper.querySelector('.save-status');
        const successMsg = wrapper.querySelector('.status-success');
        const errorMsg = wrapper.querySelector('.error-msg');
        const parentItem = wrapper.closest('.list-group-item');
        const correctiveNote = parentItem.querySelector('.corrective-note');
        const correctiveText = parentItem.querySelector('.corrective-text');
        const statusBadge = parentItem.querySelector('.status-badge');
        const taskId = wrapper.dataset.task;

        // Show/hide corrective textarea on status change
        select.addEventListener('change', () => {
            saveBtn.classList.remove('d-none');
            successMsg.classList.add('d-none');
            errorMsg.classList.add('d-none');

            if(select.value === 'non_compliant'){
                correctiveWrapper.classList.remove('d-none');
            } else {
                correctiveWrapper.classList.add('d-none');
                textarea.value = '';
            }
        });

        textarea.addEventListener('input', () => {
            saveBtn.classList.remove('d-none');
            successMsg.classList.add('d-none');
            errorMsg.classList.add('d-none');
        });

        // Save status and corrective action
        saveBtn.addEventListener('click', () => {
            saveBtn.disabled = true;
            saveBtn.innerText = 'Saving...';
            errorMsg.classList.add('d-none');
            
            fetch(`{{ route('api.tasks.update', 'TASK_ID') }}`.replace('TASK_ID', taskId), {
                method: 'PATCH',
                headers: {
                    'Content-Type':'application/json',
                    'Accept':'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Authorization': "Bearer {{ auth()->user()->createToken('api-token')->plainTextToken }}"
                },
                body: JSON.stringify({
                    status: select.value,
                    corrective_action: textarea.value || null
                })
            })
            .then(res => res.ok ? res.json() : res.json().then(err => { throw err }))
            .then(response => {
                saveBtn.disabled = false;
                saveBtn.innerText = 'Save';
                saveBtn.classList.add('d-none');
                successMsg.classList.remove('d-none');

                // Update badge dynamically
                if(statusBadge && response.data.task.status_label){
                    statusBadge.innerText = response.data.task.status_label;
                    statusBadge.className = 'badge rounded-pill fs-7 px-3 py-1';
                    if(response.data.task.status === 'completed') statusBadge.classList.add('bg-success');
                    else if(response.data.task.status === 'pending') statusBadge.classList.add('bg-warning','text-dark');
                    else if(response.data.task.status === 'non_compliant') statusBadge.classList.add('bg-danger');
                    else statusBadge.classList.add('bg-secondary');
                }

                // Show corrective note if non-compliant
                if(response.data.task.status === 'non_compliant' && response.data.task.corrective_action){
                    correctiveNote.style.display = 'block';
                    correctiveText.innerText = response.data.task.corrective_action;
                    correctiveWrapper.classList.add('d-none');
                } else {
                    correctiveNote.style.display = 'none';
                    correctiveWrapper.classList.add('d-none');
                }
            })
            .catch(err => {
                saveBtn.disabled = false;
                saveBtn.innerText = 'Save';
                if(err.message){
                    errorMsg.innerText = err.message;
                    errorMsg.classList.remove('d-none');
                } else {
                    alert('Failed to update task');
                }
            });
        });
    });
});
</script>