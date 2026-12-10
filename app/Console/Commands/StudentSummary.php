<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Student;

#[Signature('students:summary')]
#[Description('Display a summary of student records')]
class StudentSummary extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $totalStudents = Student::count();

        $activeStudents = Student::where('status', 'active')->count();

        $inactiveStudents = Student::where('status', 'inactive')->count();

        $this->info('STUDENT SUMMARY REPORT');
        $this->line('----------------------');

        $this->table(
            ['Category', 'Total'],
            [
                ['All Students', $totalStudents],
                ['Active Students', $activeStudents],
                ['Inactive Students', $inactiveStudents],
            ]
        );

        return Command::SUCCESS;
    }
}
