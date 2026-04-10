<?php

namespace App\Http\Controllers;
use App\Models\Task;
use App\Models\User;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\Request;
use App\Services\UserService;
use Spatie\Activitylog\Models\Activity;
use App\Services\ResponseService;

class TaskController extends Controller
{
   
    protected $userService;
    protected $responseService;

    public function __construct(UserService $userService, ResponseService $responseService)
    {
        $this->userService = $userService;
        $this->responseService = $responseService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // dd(auth()->user()->createToken('api-token')->plainTextToken);
        $this->authorize('viewAny', Task::class);
        $tasks = Task::with('assignedUser')
            ->when(auth()->user()->isUser(), function ($query) {
                $query->where('assigned_user', auth()->id());
            })
            ->status($request->status)
            ->assignedUser($request->assigned_user)
            ->due($request->due)
            ->latest()
            ->paginate(10);

        $users = $this->userService->getLatestUsers();

        return view('pages.task.index', compact('tasks', 'users'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        Task::create($request->validated());
        return $this->responseService->redirectWeb('tasks.index', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);
        $statusUpdates = Activity::where('log_name', 'task')
            ->where('subject_type', Task::class)
            ->where('subject_id', $task->id)
            ->where('description', 'updated')
            ->latest()
            ->get()
            ->map(function($activity) {
                return [
                    'causer_name' => $activity->causer?->name ?? 'System',
                    'old_status' => $activity->properties['old']['status'] ?? null,
                    'new_status' => $activity->properties['attributes']['status'] ?? null,
                    'created_at' => $activity->created_at->format('d/m/Y H:i'),
                ];
            });
        return view('pages.task.show', [
            'task' => $task->load('assignedUser'),
            'statusUpdates' => $statusUpdates,
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);
        $task->update($request->validated());
        return $this->responseService->redirectWeb('tasks.index', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();
        return $this->responseService->redirectWeb('tasks.index', 'Task deleted successfully.');
    }
}
