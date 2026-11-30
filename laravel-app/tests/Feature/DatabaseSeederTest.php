<?php

namespace Tests\Feature;

use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_loads_assignment_data_and_fictitious_staff(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('courses', 10);
        $this->assertDatabaseCount('staff', 5);
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('courses', [
            'code' => 'ITT101',
            'name' => 'Computer Information Systems',
        ]);
        $this->assertDatabaseHas('staff', [
            'email' => 'taylor.morgan@example.test',
        ]);
        $this->assertDatabaseHas('users', [
            'name' => 'IT Portal Admin',
            'email' => 'admin@ucc.edu.jm',
        ]);
    }

    public function test_message_model_saves_a_contact_message(): void
    {
        $message = Message::create([
            'name' => 'Sam Example',
            'email' => 'sam@example.test',
            'subject' => 'Test message',
            'message' => 'A sample contact message.',
        ]);

        $this->assertDatabaseHas('messages', [
            'id' => $message->id,
            'email' => 'sam@example.test',
        ]);
        $this->assertNotNull($message->created_at);
    }
}
