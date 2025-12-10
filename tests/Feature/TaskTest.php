<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $project;
    protected $token;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutExceptionHandling();


        $this->user = User::factory()->create();
        $this->project = Project::factory()->create(['user_id' => $this->user->id]);
        $this->token = $this->user->createToken('test')->plainTextToken;
    }

    /**
     * Test user can create a task.
     */
    public function test_user_can_create_task(): void
    {
        $response = $this->withHeader('Authorization', "Bearer $this->token")
            ->postJson("/api/projects/{$this->project->id}/tasks", [
                'title' => 'Test Task',
                'description' => 'Test Description',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => ['id', 'title', 'description', 'completed'],
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'project_id' => $this->project->id,
        ]);
    }

    /**
     * Test user can list project tasks.
     */
    public function test_user_can_list_tasks(): void
    {
        Task::factory()->count(3)->create(['project_id' => $this->project->id]);

        $response = $this->withHeader('Authorization', "Bearer $this->token")
            ->getJson("/api/projects/{$this->project->id}/tasks");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'title', 'description', 'completed'],
                ],
            ])
            ->assertJsonCount(3, 'data');
    }

    /**
     * Test user can update a task.
     */
    public function test_user_can_update_task(): void
    {
        $task = Task::factory()->create(['project_id' => $this->project->id]);

        $response = $this->withHeader('Authorization', "Bearer $this->token")
            ->putJson("/api/projects/{$this->project->id}/tasks/{$task->id}", [
                'title' => 'Updated Task',
                'completed' => true,
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => ['id', 'title', 'completed'],
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Task',
            'completed' => true,
        ]);
    }

    /**
     * Test user can toggle task completion.
     */
    public function test_user_can_toggle_task_completion(): void
    {
        $task = Task::factory()->create([
            'project_id' => $this->project->id,
            'completed' => false,
        ]);

        $response = $this->withHeader('Authorization', "Bearer $this->token")
            ->patchJson("/api/projects/{$this->project->id}/tasks/{$task->id}/complete");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => ['id', 'completed'],
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'completed' => true,
        ]);
    }

    /**
     * Test user can delete a task.
     */
    public function test_user_can_delete_task(): void
    {
        $task = Task::factory()->create(['project_id' => $this->project->id]);

        $response = $this->withHeader('Authorization', "Bearer $this->token")
            ->deleteJson("/api/projects/{$this->project->id}/tasks/{$task->id}");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Tarea eliminada exitosamente',
            ]);

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }
}
