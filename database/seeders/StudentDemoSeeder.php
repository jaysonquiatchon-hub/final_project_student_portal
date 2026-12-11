<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Program;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentDemoSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            'BSIT' => 'Bachelor of Science in Information Technology',
            'BSCS' => 'Bachelor of Science in Computer Science',
            'BSBA' => 'Bachelor of Science in Business Administration',
            'BSA' => 'Bachelor of Science in Accountancy',
            'BSED' => 'Bachelor of Secondary Education',
        ];

        foreach ($programs as $code => $name) {
            Program::updateOrCreate(
                ['code' => $code],
                [
                    'name' => "{$code} — {$name}",
                    'status' => 'active',
                ],
            );
        }

        $this->call(CourseSeeder::class);

        $students = [
            ['Chloe', 'Bartoletti', 'BSA', 3, '2004-03-12'],
            ['Rahul', 'Bernier', 'BSED', 1, '2006-08-21'],
            ['Mikel', 'Corkery', 'BSBA', 1, '2006-11-05'],
            ['Nathaniel', 'Cremin', 'BSBA', 3, '2004-06-17'],
            ['Ulises', 'Farrell', 'BSBA', 2, '2005-02-28'],
            ['Katerina', 'Feeney', 'BSCS', 2, '2005-09-09'],
            ['Favian', 'Feest', 'BSBA', 1, '2006-04-14'],
            ['Denick', 'Katlison', 'BSCS', 4, '2003-12-03'],
            ['Maggie', 'Hudson', 'BSIT', 3, '2004-07-25'],
            ['Gail', 'Jaskolski', 'BSA', 4, '2003-10-19'],
            ['Isabella', 'Santos', 'BSIT', 1, '2006-01-30'],
            ['Mateo', 'Reyes', 'BSCS', 2, '2005-05-08'],
            ['Sofia', 'Cruz', 'BSBA', 3, '2004-09-16'],
            ['Liam', 'Bennett', 'BSED', 2, '2005-12-11'],
            ['Amara', 'Villanueva', 'BSA', 1, '2006-06-22'],
            ['Ethan', 'Morgan', 'BSIT', 4, '2003-04-02'],
            ['Nina', 'Flores', 'BSCS', 3, '2004-01-13'],
            ['Caleb', 'Turner', 'BSBA', 4, '2003-08-27'],
            ['Maya', 'Garcia', 'BSED', 1, '2006-10-06'],
            ['Noah', 'Dela Cruz', 'BSA', 2, '2005-03-19'],
        ];

        foreach ($students as $index => [$firstName, $lastName, $programCode, $yearLevel, $birthDate]) {
            $studentNumber = '2026-'.str_pad((string) (90001 + $index), 5, '0', STR_PAD_LEFT);

            $student = Student::firstOrCreate(
                ['student_number' => $studentNumber],
                [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'email' => strtolower("student{$studentNumber}@example.test"),
                    'birth_date' => $birthDate,
                    'year_level' => $yearLevel,
                    'program_id' => Program::where('code', $programCode)->value('id'),
                ],
            );

            $firstCourse = Course::query()
                ->where('program_id', $student->program_id)
                ->where('year_level', $student->year_level)
                ->where('status', 'active')
                ->orderByRaw("CASE semester WHEN '1st' THEN 1 WHEN '2nd' THEN 2 ELSE 3 END")
                ->orderBy('code')
                ->firstOrFail();

            $academicYear = now()->year.'-'.(now()->year + 1);
            $enrollment = Enrollment::query()
                ->where('student_id', $student->id)
                ->where('academic_year', $academicYear)
                ->where('term', $firstCourse->semester)
                ->first();

            if (! $enrollment) {
                $enrollment = Enrollment::factory()->create([
                    'reference_number' => sprintf('DEMO-ENR-%s-%05d', now()->year, $student->id),
                    'student_id' => $student->id,
                    'program_id' => $student->program_id,
                    'academic_year' => $academicYear,
                    'term' => $firstCourse->semester,
                ]);
            }

            $courseIds = Course::query()
                ->where('program_id', $student->program_id)
                ->where('year_level', $student->year_level)
                ->where('semester', $enrollment->term)
                ->where('status', 'active')
                ->orderBy('code')
                ->limit(3)
                ->pluck('id');

            $enrollment->courses()->syncWithoutDetaching($courseIds->all());
            $student->courses()->syncWithoutDetaching(
                $courseIds->mapWithKeys(fn (int $courseId): array => [
                    $courseId => ['enrollment_id' => $enrollment->id],
                ])->all(),
            );
        }
    }
}
