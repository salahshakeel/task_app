<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Enums\UserRole;
class TaskFeatureTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function manager_can_create_task()
    {
        $user = User::factory()->create([
            'role' => UserRole::MANAGER->value
        ]);

        $this->actingAs($user);

        $response = $this->post(route('tasks.store'), [
            'title' => 'Test Task',
            'description' => 'Testing task creation',
            'due_date' => now()->addDay()->format('Y-m-d'),
            'assigned_user' => $user->id,
            'priority' => 'high',
            'status' => 'pending',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'priority' => 'high'
        ]);
    }

    /** @test */
    public function user_can_view_tasks_dashboard()
    {
        $user = User::factory()->create();

        Task::factory()->count(3)->create([
            'assigned_user' => $user->id
        ]);

        $this->actingAs($user);

        $response = $this->get(route('tasks.index'));

        $response->assertStatus(200);
        $response->assertViewIs('pages.task.index');
    }

    /** @test */
    public function user_can_mark_task_completed()
    {
        $user = User::factory()->create();

        $task = Task::factory()->create([
            'assigned_user' => $user->id,
            'status' => 'pending'
        ]);

        $this->actingAs($user);

        $response = $this->putJson(route('api.tasks.update', $task->id), [
            'status' => 'completed'
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'completed'
        ]);
    }

    /** @test */
    public function non_compliant_requires_corrective_action()
    {
        $user = User::factory()->create();

        $task = Task::factory()->create([
            'assigned_user' => $user->id,
        ]);

        $this->actingAs($user);

        $response = $this->putJson(route('api.tasks.update', $task->id), [
            'status' => 'non_compliant'
        ]);

        $response->assertStatus(422);
    }

    /** @test */
    public function user_can_mark_task_non_compliant_with_corrective_action()
    {
        $user = User::factory()->create();

        $task = Task::factory()->create([
            'assigned_user' => $user->id,
            'status' => 'pending'
        ]);

        $this->actingAs($user);

        $response = $this->putJson(route('api.tasks.update', $task->id), [
            'status' => 'non_compliant',
            'corrective_action' => 'Replace faulty equipment and re-check'
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'non_compliant',
            'corrective_action' => 'Replace faulty equipment and re-check'
        ]);
    }

    /** @test */
    public function manager_can_delete_task()
    {
        $manager = User::factory()->create([
            'role' => UserRole::MANAGER->value
        ]);

        $task = Task::factory()->create([
            'assigned_user' => $manager->id
        ]);

        $this->actingAs($manager);

        $response = $this->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index'));

        $this->assertSoftDeleted('tasks', [
            'id' => $task->id
        ]);
    }

    /** @test */
    public function user_cannot_delete_task()
    {
        $user = User::factory()->create([
            'role' => UserRole::USER->value
        ]);

        $assignedUser = User::factory()->create();

        $task = Task::factory()->create([
            'assigned_user' => $assignedUser->id, 
        ]);

        $this->actingAs($user);

        $response = $this->delete(route('tasks.destroy', $task));

        $response->assertForbidden();
    }

   
}