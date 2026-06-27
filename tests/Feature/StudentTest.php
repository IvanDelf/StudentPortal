<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_be_created(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post('/students', [
                'student_number' => 'S-1001',
                'first_name' => 'Ada',
                'last_name' => 'Lovelace',
                'course' => 'Computer Science',
                'year_level' => 2,
                'email' => 'ada@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/students');

        $this->assertDatabaseHas('students', [
            'student_number' => 'S-1001',
            'email' => 'ada@example.com',
        ]);

        $this->assertSame(1, Student::count());
    }
}
