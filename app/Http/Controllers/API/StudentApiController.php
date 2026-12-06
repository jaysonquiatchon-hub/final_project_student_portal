<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentApiController extends Controller
{
    // Check if the authenticated user is an admin
    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()->isAdmin(), 403, 'Admin access only.');
    }

    // GET: Display all students
    public function index(Request $request)
    {
        $this->authorizeAdmin($request);

        $students = Student::with('program')
            ->latest()
            ->paginate(10);

        return StudentResource::collection($students);
    }

    // POST: Create a student
    public function store(Request $request)
    {
        $this->authorizeAdmin($request);

        $validated = $request->validate([
            'student_number' => ['required', 'string', 'max:20', 'unique:students,student_number'],
            'student_id' => ['nullable', 'string', 'max:20', 'unique:students,student_id'],
            'first_name' => ['required', 'string', 'max:60'],
            'middle_name' => ['nullable', 'string', 'max:60'],
            'last_name' => ['required', 'string', 'max:60'],
            'birth_date' => ['required', 'date', 'before:today'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'program_id' => ['required', 'integer', 'exists:programs,id'],
            'year_level' => ['required', 'integer', 'min:1', 'max:255'],
            'status' => ['sometimes', 'string', 'max:20'],
        ]);

        $student = Student::create($validated);
        $student->load('program');

        return (new StudentResource($student))
            ->response()
            ->setStatusCode(201);
    }

    // GET: Display one student
    public function show(Request $request, Student $student)
    {
        $this->authorizeAdmin($request);

        $student->load('program');

        return new StudentResource($student);
    }

    // PUT/PATCH: Update a student
    public function update(Request $request, Student $student)
    {
        $this->authorizeAdmin($request);

        $validated = $request->validate([
            'student_number' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('students', 'student_number')->ignore($student->id)],
            'student_id' => ['nullable', 'string', 'max:20', Rule::unique('students', 'student_id')->ignore($student->id)],
            'first_name' => ['sometimes', 'required', 'string', 'max:60'],
            'middle_name' => ['nullable', 'string', 'max:60'],
            'last_name' => ['sometimes', 'required', 'string', 'max:60'],
            'birth_date' => ['sometimes', 'required', 'date', 'before:today'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('students', 'email')->ignore($student->id)],
            'program_id' => ['sometimes', 'required', 'integer', 'exists:programs,id'],
            'year_level' => ['sometimes', 'required', 'integer', 'min:1', 'max:255'],
            'status' => ['sometimes', 'string', 'max:20'],
        ]);

        $student->update($validated);
        $student->load('program');

        return new StudentResource($student);
    }

    // DELETE: Remove a student
    public function destroy(Request $request, Student $student)
    {
        $this->authorizeAdmin($request);

        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully.',
        ], 200);
    }
}
