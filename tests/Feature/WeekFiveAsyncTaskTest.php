<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeekFiveAsyncTaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_ajax_search_filters_tasks(): void
    {
        $user = User::factory()->create();
        $matchingTask = Task::factory()->for($user)->create(['title' => 'Laptop repair']);
        Task::factory()->for($user)->create(['title' => 'Buy groceries']);

        $response = $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->getJson('/tasks?search=Laptop');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['id' => $matchingTask->id]);
    }

    public function test_delete_confirmation_view_can_be_loaded(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $task = Task::factory()->create();

        $response = $this->actingAs($admin)->get("/tasks/{$task->id}/delete");

        $response->assertOk()
            ->assertSee('Are you sure you want to delete this task?')
            ->assertSee($task->title);
    }

    public function test_regular_user_cannot_edit_or_delete_a_task(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create();

        $this->actingAs($user)->get("/tasks/{$task->id}/edit")->assertForbidden();

        $this->actingAs($user)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->delete("/tasks/{$task->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
    }

    public function test_admin_can_delete_a_task(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $task = Task::factory()->create();

        $response = $this->actingAs($admin)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->delete("/tasks/{$task->id}");

        $response->assertNoContent();
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}
