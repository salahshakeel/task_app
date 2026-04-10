<?php

namespace App\Http\Controllers\Api;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateTaskStatusRequest;
use App\Notifications\TaskNonCompliantNotification;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use App\Enums\UserRole;
use App\Services\ResponseService;
class TaskController extends Controller
{
    protected $responseService;


    public function __construct(ResponseService $responseService)
    {
        $this->responseService = $responseService;
    }

    /**
     * @OA\Get(
     *   path="/api/tasks",
     *   summary="Get tasks",
     *   security={{"sanctum": {}}},
     *   @OA\Response(response=200, description="OK")
     * )
     */
    public function index()
    {
        $tasks = auth()->user()->tasks()->latest()->paginate(10);
        return $this->responseService->respondApi([
                'tasks' => $tasks
        ]);
    }

    /**
     * @OA\Get(
     *   path="/api/tasks/{id}",
     *   summary="Get task details",
     *   security={{"sanctum": {}}},
     *   @OA\Parameter(
     *     name="id",
     *     in="path",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\Response(response=200, description="OK"),
     *   @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function show(Task $task)
    {
        $this->authorize('view', $task);

       return $this->responseService->respondApi([
            'task' => $task->load('assignedUser')->append(['status_label', 'priority_label'])
        ]);
    }
   
    /**
     * @OA\Put(
     *   path="/api/tasks/{id}",
     *   summary="Update task status",
     *   security={{"sanctum": {}}},
     *   @OA\Parameter(
     *     name="id",
     *     in="path",
     *     required=true,
     *     @OA\Schema(type="integer")
     *   ),
     *   @OA\RequestBody(
     *     @OA\MediaType(
     *       mediaType="application/json",
     *       @OA\Schema(
     *         @OA\Property(property="status", type="string", enum={"compliant", "non_compliant"}),
     *         @OA\Property(property="corrective_action", type="string")
     *       )
     *     )
     *   ),
     *   @OA\Response(response=200, description="OK"),
     *   @OA\Response(response=403, description="Forbidden"),
     *   @OA\Response(response=422, description="Unprocessable Entity")
     * )
     */
    public function update(UpdateTaskStatusRequest $request, Task $task)
    {
        $this->authorize('updateStatus', $task);
        $task->update($request->validated());
        return $this->responseService->respondApi([
            'task' => $task->refresh()->append([
                'status_label',
                'priority_label'
            ])
        ]);
    }
}