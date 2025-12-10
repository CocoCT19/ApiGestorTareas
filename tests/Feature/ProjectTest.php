<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $token;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test')->plainTextToken;
    }

    /**
     * Test user can create a project.
     */
    public function test_user_can_create_project(): void
    {
        $response = $this->withHeader('Authorization', "Bearer $this->token")
            ->postJson('/api/projects', [
                'name' => 'Test Project',
                'description' => 'Test Description',
                'deadline' => now()->addDays(30)->format('Y-m-d H:i:s'),
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => ['id', 'name', 'description', 'deadline'],
            ]);

        $this->assertDatabaseHas('projects', [
            'name' => 'Test Project',
            'user_id' => $this->user->id,
        ]);
    }

    /**
     * Test user can list their projects.
     */
    public function test_user_can_list_projects(): void
    {
        Project::factory()->count(3)->create(['user_id' => $this->user->id]);

        $response = $this->withHeader('Authorization', "Bearer $this->token")
            ->getJson('/api/projects');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'description', 'deadline'],
                ],
            ])
            ->assertJsonCount(3, 'data');
    }

    /**
     * Test user can view their project.
     */
    public function test_user_can_view_project(): void
    {
        $project = Project::factory()->create(['user_id' => $this->user->id]);

        $response = $this->withHeader('Authorization', "Bearer $this->token")
            ->getJson("/api/projects/$project->id");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => ['id', 'name', 'description', 'deadline'],
            ]);
    }

    /**
     * Test user can update their project.
     */
    public function test_user_can_update_project(): void
    {
        $project = Project::factory()->create(['user_id' => $this->user->id]);

        $response = $this->withHeader('Authorization', "Bearer $this->token")
            ->putJson("/api/projects/$project->id", [
                'name' => 'Updated Project',
                'deadline' => now()->addDays(60)->format('Y-m-d H:i:s'),
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => ['id', 'name'],
            ]);

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'name' => 'Updated Project',
        ]);
    }

    /**
     * Test user can delete their project.
     */
    public function test_user_can_delete_project(): void
    {
        $project = Project::factory()->create(['user_id' => $this->user->id]);

        $response = $this->withHeader('Authorization', "Bearer $this->token")
            ->deleteJson("/api/projects/$project->id");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Proyecto eliminado exitosamente',
            ]);

        $this->assertDatabaseMissing('projects', [
            'id' => $project->id,
        ]);
    }

    /**
     * Test user cannot access other user's project.
     */
    public function test_user_cannot_access_other_user_project(): void
    {
        $otherUser = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->withHeader('Authorization', "Bearer $this->token")
            ->getJson("/api/projects/$project->id");

        $response->assertStatus(403);
    }
}
