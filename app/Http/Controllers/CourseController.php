<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\EnrollmentApplication;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'program_id' => ['nullable', 'integer', Rule::exists('programs', 'id')],
            'year_level' => ['nullable', 'integer', 'between:1,5'],
        ]);
        $search = trim($filters['search'] ?? '');

        $courses = Course::query()
            ->with('program')
            ->where('status', 'active')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($courses) use ($search): void {
                    $courses->where('code', 'like', '%'.$search.'%')
                        ->orWhere('title', 'like', '%'.$search.'%');
                });
            })
            ->when(
                $filters['program_id'] ?? null,
                fn ($query, $programId) => $query->where('program_id', $programId)
            )
            ->when(
                $filters['year_level'] ?? null,
                fn ($query, $yearLevel) => $query->where('year_level', $yearLevel)
            )
            ->orderBy('program_id')
            ->orderBy('year_level')
            ->orderBy('code')
            ->paginate(20)
            ->withQueryString();

        $programs = Program::query()
            ->whereHas('courses', fn ($query) => $query->where('status', 'active'))
            ->orderBy('name')
            ->get();

        return view('courses.index', [
            'courses' => $courses,
            'programs' => $programs,
            'search' => $search,
            'programId' => $filters['program_id'] ?? '',
            'yearLevel' => $filters['year_level'] ?? '',
        ]);
    }

    public function create(): View
    {
        return view('courses.create', [
            'programs' => Program::query()->where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function show(Course $course): View
    {
        return view('courses.show', [
            'course' => $course->load('program'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Course::create($this->validatedData($request) + ['status' => 'active']);

        return redirect()->route('courses.index')->with('success', 'Course created.');
    }

    public function edit(Course $course): View
    {
        return view('courses.edit', [
            'course' => $course,
            'programs' => Program::query()
                ->where('status', 'active')
                ->orWhereKey($course->program_id)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $data = $this->validatedData($request, $course);
        $catalogFieldsChanged = collect(['code', 'title', 'units', 'year_level', 'semester', 'program_id'])
            ->contains(fn (string $field): bool => (string) $course->{$field} !== (string) $data[$field]);
        $isReferenced = $course->students()->exists()
            || Enrollment::query()->whereHas('courses', fn ($query) => $query->whereKey($course->id))->exists()
            || EnrollmentApplication::query()->whereHas('subjects', fn ($query) => $query->whereKey($course->id))->exists();

        if ($catalogFieldsChanged && $isReferenced) {
            return back()
                ->withErrors(['course' => 'This subject is part of an enrollment or application history. Create a new subject to preserve those academic records.'])
                ->withInput();
        }

        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'Course updated.');
    }

    private function validatedData(Request $request, ?Course $course = null): array
    {
        return $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('courses', 'code')
                    ->where('program_id', $request->input('program_id'))
                    ->ignore($course),
            ],
            'title' => ['required', 'string', 'max:255'],
            'units' => ['required', 'integer', 'min:1', 'max:12'],
            'year_level' => ['required', 'integer', 'min:1', 'max:5'],
            'semester' => ['required', 'string', 'max:20'],
            'program_id' => ['required', 'exists:programs,id'],
        ]);
    }
}
