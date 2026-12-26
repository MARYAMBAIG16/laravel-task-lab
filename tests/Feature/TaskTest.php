<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    private array $form = ['title' => 'Jenkins lab', 'course' => 'DevOps', 'due_date' => '2027-01-10', 'status' => 'Pending'];

    public function test_home_page_redirects_to_tasks(): void
    {
        $this->get('/')->assertRedirect('/tasks');
    }

    public function test_task_page_loads(): void
    {
        $this->get('/tasks')->assertOk()->assertSee('No tasks have been added yet.');
    }

    public function test_task_can_be_added(): void
    {
        $this->post('/tasks', $this->form)->assertRedirect('/tasks');
        $this->get('/tasks')->assertSee('Jenkins lab');
    }

    public function test_task_can_be_updated(): void
    {
        $task = Task::factory()->create();
        $this->put("/tasks/{$task->id}", ['status' => 'Done'] + $this->form)->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'Done']);
    }

    public function test_task_can_be_deleted(): void
    {
        $task = Task::factory()->create();
        $this->delete("/tasks/{$task->id}")->assertRedirect('/tasks');
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_empty_title_is_rejected(): void
    {
        $this->post('/tasks', ['title' => ''] + $this->form)->assertSessionHasErrors('title');
        $this->assertDatabaseCount('tasks', 0);
    }
}
