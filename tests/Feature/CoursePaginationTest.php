<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoursePaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_list_displays_two_courses_per_page(): void
    {
        $user = User::factory()->create();
        $this->createCourses($user, 3);

        $response = $this->actingAs($user)->get('/courses');

        $response
            ->assertOk()
            ->assertViewHas('courses', fn ($courses): bool => $courses->perPage() === 2
                && $courses->count() === 2);
    }

    public function test_course_search_returns_the_requested_page_of_two_courses(): void
    {
        $user = User::factory()->create();
        $this->createCourses($user, 3);

        $response = $this->actingAs($user)->get('/courses/search?search=Course&page=2');

        $response
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2)
            ->assertJsonPath('courses.0.name', fn (string $name): bool => str_starts_with($name, 'Course '))
            ->assertJsonMissingPath('courses.1');
    }

    private function createCourses(User $user, int $count): void
    {
        foreach (range(1, $count) as $number) {
            $user->courses()->create([
                'name' => "Course {$number}",
                'description' => 'Course description',
                'duration' => '12 weeks',
                'fee' => 100,
                'difficulty' => 'Easy',
                'is_active' => true,
            ]);
        }
    }
}
