<?php

namespace Tests\Feature\Task;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateTaskTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_create_task()
    {
        $payload = [
            'title' => 'New task',
            'description' => 'Testing',
        ];

        $res = $this->postJson('/api/tasks', $payload);

        $res->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'description',
                    'is_completed',
                    'created_at',
                ]
            ])
            ->assertJsonFragment([
                'title' => 'New task',
                'description' => 'Testing',
                'is_completed' => false,
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'New task',
            'description' => 'Testing',
            'is_completed' => false,
        ]);
    }

    /** @test */
    public function it_fails_validation_if_title_missing()
    {
        $res = $this->postJson('/api/tasks', [
            // no title
            'description' => 'Desc',
        ]);

        $res->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    /** @test */
    public function description_is_optional()
    {
        $res = $this->postJson('/api/tasks', [
            'title' => 'Task without description',
        ]);

        $res->assertCreated()
            ->assertJsonFragment([
                'title' => 'Task without description',
                'description' => null,
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Task without description',
            'description' => null,
        ]);
    }
}
