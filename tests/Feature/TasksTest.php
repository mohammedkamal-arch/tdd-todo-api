<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TasksTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_guest_cannot_create_task(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Task',
            'description' => 'This is a test task.',
        ]);

        $response->assertStatus(401);
    }

    public function test_title_can_not_be_empty(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/tasks', [
            'title' => '',
            'description' => 'This is a test task.',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('title');
    }

    public function test_description_is_optional(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/tasks', [
            'title' => 'Test Task',
            'description' => '',
        ]);

        $response->assertStatus(201);
        $response->assertJsonFragment([
            'title' => 'Test Task',
            'description' => null,
        ]);
    }

    public function test_user_can_create_task(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/tasks', [
        'title' => 'Learn TDD',
        'description' => 'Practice daily'
    ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('tasks', [
            'title' => 'Learn TDD',
            'user_id' => $user->id,
            'is_completed' => false
        ]);
    }

    public function test_task_is_saved_to_the_database(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/tasks', [
            'title' => 'Test Task',
            'description' => 'This is a test task.',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'user_id' => $user->id,
            'is_completed' => false
        ]);
    }

    public function test_is_completed_defaults_to_false(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/tasks', [
            'title' => 'Test Task',
            'description' => 'This is a test task.',
        ]);

        $response->assertStatus(201);
        $response->assertJsonFragment([
            'is_completed' => false,
        ]);
    }

    public function test_response_contains_task_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/tasks', [
            'title' => 'Test Task',
            'description' => 'This is a test task.',
        ]);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'id',
            'title',
            'description',
            'is_completed',
            'completed_at',
            'created_at',
            'updated_at',
        ]);
    }
}
