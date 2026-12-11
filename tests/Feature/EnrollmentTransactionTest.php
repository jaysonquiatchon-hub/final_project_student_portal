<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Program;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\StudentDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_routes_explain_that_accounts_are_created_after_approval(): void
    {
        $this->get('/portal/register')
            ->assertRedirect('/student/login')
            ->assertSessionHas('status', 'Student portal accounts are created automatically after an enrollment application is approved. Check your email for your login details.');

        $this->post('/portal/register', [
            'email' => 'applicant@example.test',
            'password' => 'user-chosen-password',
        ])->assertRedirect('/student/login')
            ->assertSessionHas('status');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_seeded_admin_can_log_in_using_the_configured_email(): void
    {
        config(['student_portal.admin_password' => 'safe-test-password']);
        $this->seed(AdminUserSeeder::class);

        $this->post('/admin/login', [
            'username' => config('student_portal.admin_email'),
            'password' => 'safe-test-password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs(User::where('email', config('student_portal.admin_email'))->firstOrFail());
        $this->get('/dashboard')->assertOk();
    }

    public function test_student_demo_seeder_creates_repeatable_related_enrollment_records(): void
    {
        $this->seed(StudentDemoSeeder::class);

        $this->assertDatabaseCount('students', 20);
        $this->assertDatabaseCount('enrollments', 20);

        $enrollment = Enrollment::with(['student', 'courses'])->firstOrFail();
        $this->assertSame($enrollment->student->program_id, $enrollment->program_id);
        $this->assertNotEmpty($enrollment->courses);

        $course = $enrollment->courses->first();
        $this->assertDatabaseHas('course_student', [
            'student_id' => $enrollment->student_id,
            'course_id' => $course->id,
            'enrollment_id' => $enrollment->id,
        ]);

        $this->seed(StudentDemoSeeder::class);
        $this->assertDatabaseCount('students', 20);
        $this->assertDatabaseCount('enrollments', 20);
    }

    public function test_incorrect_login_credentials_do_not_authenticate(): void
    {
        $this->post('/student/login', [
            'username' => 'unknown@example.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_student_email_login_is_case_insensitive(): void
    {
        $student = $this->registerStudent('STU-2026-114');
        $this->post('/portal/logout')->assertRedirect('/student/login');

        $this->post('/student/login', [
            'username' => strtoupper($student->email),
            'password' => 'secure-password',
        ])->assertRedirect('/student/dashboard');

        $this->assertAuthenticatedAs($student->user);
    }

    public function test_term_enrollment_request_routes_are_removed(): void
    {
        $this->registerStudent('STU-ROUTE-001');

        $this->get('/student/enrollments/create')->assertNotFound();
        $this->post('/student/enrollments')->assertNotFound();
        $this->get('/admin/enrollments')->assertNotFound();
    }

    public function test_admin_application_history_does_not_link_to_term_enrollment_requests(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/enrollment-applications/history')
            ->assertOk()
            ->assertDontSee('Term Enrollment Requests');
    }

    public function test_students_cannot_open_admin_pages_or_write_grades(): void
    {
        $student = $this->registerStudent('STU-2026-102');
        $course = Course::create([
            'code' => 'IT102',
            'title' => 'Foundations of Computing',
            'units' => 3,
            'year_level' => 1,
            'program_id' => $student->program_id,
        ]);
        $student->courses()->attach($course->id);
        $enrollment = Enrollment::create([
            'reference_number' => 'ENR-2026-000102',
            'student_id' => $student->id,
            'program_id' => $student->program_id,
            'academic_year' => '2026-2027',
            'term' => '1st',
            'status' => 'enrolled',
        ]);
        $enrollment->courses()->attach($course->id);

        $this->get('/students')->assertForbidden();
        $this->get('/admin/enrollments')->assertNotFound();
        $this->post("/students/{$student->id}/enrollments/{$enrollment->reference_number}/courses/{$course->id}/grade", ['grade' => '1.00'])
            ->assertForbidden();
    }

    public function test_a_student_cannot_view_another_students_enrollment(): void
    {
        $student = $this->registerStudent('STU-2026-104');
        $enrollment = Enrollment::create([
            'reference_number' => 'ENR-2026-000104',
            'student_id' => $student->id,
            'program_id' => $student->program_id,
            'academic_year' => '2026-2027',
            'term' => '1st',
            'status' => 'enrolled',
        ]);
        $this->registerStudent('STU-2026-105');

        $this->get('/student/enrollments/'.$enrollment->reference_number)->assertNotFound();
    }

    public function test_admin_can_manage_courses_while_students_cannot_access_course_management(): void
    {
        $student = $this->registerStudent('STU-2026-106');
        $this->get('/courses')->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get('/courses')
            ->assertOk()
            ->assertSee(route('students.index'), false)
            ->assertSee('Student Directory')
            ->assertSee('Add Course');
        $this->get('/courses/create')->assertOk();

        $this->post('/courses', [
            'code' => 'IT106',
            'title' => 'Secure Systems',
            'units' => 3,
            'year_level' => 2,
            'semester' => '1st',
            'program_id' => $student->program_id,
        ])->assertRedirect('/courses');

        $this->assertDatabaseHas('courses', ['code' => 'IT106', 'program_id' => $student->program_id]);
        $courseId = Course::where('code', 'IT106')->value('id');
        $this->get('/courses/'.$courseId.'/edit')->assertOk();
        $this->put('/courses/'.$courseId, [
            'code' => 'IT106',
            'title' => 'Secure Systems Revised',
            'units' => 3,
            'year_level' => 2,
            'semester' => '1st',
            'program_id' => $student->program_id,
        ])->assertRedirect('/courses');

        $this->assertDatabaseHas('courses', ['id' => $courseId, 'title' => 'Secure Systems Revised']);
        $this->get('/courses/'.$courseId)
            ->assertOk()
            ->assertSee('Secure Systems Revised')
            ->assertDontSee('Archive course');

        $this->delete('/courses/'.$courseId)->assertStatus(405);
        $this->assertDatabaseHas('courses', ['id' => $courseId, 'status' => 'active']);
    }

    public function test_admin_student_profile_updates_keep_linked_login_details_in_sync(): void
    {
        $student = $this->registerStudent('STU-2026-113');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put('/students/'.$student->id, [
                'student_number' => $student->student_number,
                'first_name' => 'Casey Updated',
                'last_name' => 'Student',
                'email' => 'casey.updated@example.test',
                'birth_date' => $student->birth_date->toDateString(),
                'year_level' => $student->year_level,
                'program_id' => $student->program_id,
                'status' => 'active',
            ])
            ->assertRedirect('/students');

        $this->assertDatabaseHas('users', [
            'id' => $student->user_id,
            'name' => 'Casey Updated Student',
            'email' => 'casey.updated@example.test',
        ]);
    }

    public function test_admin_cannot_update_a_grade_for_a_course_not_assigned_to_that_student(): void
    {
        $student = $this->registerStudent('STU-2026-112');
        $course = Course::create([
            'code' => 'IT112',
            'title' => 'Unassigned Course',
            'units' => 3,
            'year_level' => 1,
            'program_id' => $student->program_id,
        ]);
        $enrollment = Enrollment::create([
            'reference_number' => 'ENR-2026-000112',
            'student_id' => $student->id,
            'program_id' => $student->program_id,
            'academic_year' => '2026-2027',
            'term' => '1st',
            'status' => 'enrolled',
        ]);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->post("/students/{$student->id}/enrollments/{$enrollment->reference_number}/courses/{$course->id}/grade", ['grade' => '1.00'])
            ->assertNotFound();
    }

    private function registerStudent(string $studentNumber): Student
    {
        $program = Program::create([
            'code' => 'P'.(Program::count() + 1),
            'name' => 'Program '.(Program::count() + 1),
        ]);
        $email = strtolower($studentNumber).'@example.test';
        $user = User::factory()->create([
            'name' => 'Casey Student',
            'email' => $email,
            'password' => 'secure-password',
            'role' => 'student',
        ]);
        $student = Student::create([
            'user_id' => $user->id,
            'student_number' => $studentNumber,
            'student_id' => $studentNumber,
            'first_name' => 'Casey',
            'last_name' => 'Student',
            'email' => $email,
            'birth_date' => '2005-04-10',
            'year_level' => 1,
            'program_id' => $program->id,
            'status' => 'active',
        ]);

        $this->actingAs($user)->withSession(['portal_access' => true]);
        $this->assertAuthenticatedAs($student->user);
        $this->assertSame('student', $student->user->role);
        $this->assertNotNull($student->user->student);

        return $student;
    }
}
