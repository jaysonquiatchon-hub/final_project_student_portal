@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Course Offerings</h1>
    @if (auth()->user()?->role === 'admin')
        <div class="d-flex gap-2">
            <a href="{{ route('courses.create') }}" class="btn btn-primary">Add Course</a>
            <a href="{{ route('students.index') }}" class="btn btn-outline-primary">Student Directory</a>
        </div>
    @endif
</div>

<form method="GET" action="{{ url()->current() }}" class="row g-2 mb-3">
    <div class="col-md-5">
        <label for="course-search" class="visually-hidden">Search courses</label>
        <input
            id="course-search"
            name="search"
            value="{{ $search }}"
            class="form-control"
            placeholder="Search course code or title"
            data-live-search
            data-live-search-min-length="1"
        >
    </div>
    <div class="col-md-3">
        <label for="course-program" class="visually-hidden">Filter by program</label>
        <select id="course-program" name="program_id" class="form-select" data-auto-submit>
            <option value="">All programs</option>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}" @selected((string) $programId === (string) $program->id)>
                    {{ $program->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label for="course-year-level" class="visually-hidden">Filter by year level</label>
        <select id="course-year-level" name="year_level" class="form-select" data-auto-submit>
            <option value="">All year levels</option>
            @foreach (range(1, 5) as $level)
                <option value="{{ $level }}" @selected((string) $yearLevel === (string) $level)>
                    Year {{ $level }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <a href="{{ url()->current() }}" class="btn btn-outline-secondary w-100">Clear</a>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped bg-white align-middle">
        <thead>
            <tr>
                <th>Code</th>
                <th>Title</th>
                <th>Units</th>
                <th>Year Level</th>
                <th>Program</th>
                @if (auth()->user()?->role === 'admin')
                    <th>Actions</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($courses as $course)
                <tr>
                    <td class="fw-semibold">{{ $course->code }}</td>
                    <td>{{ $course->title }}</td>
                    <td>{{ $course->units }}</td>
                    <td>Year {{ $course->year_level }}</td>
                    <td>{{ $course->program?->name ?? 'Unassigned' }}</td>
                    @if (auth()->user()?->role === 'admin')
                        <td class="text-nowrap">
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-primary">View</a>
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()?->role === 'admin' ? 6 : 5 }}" class="text-center text-muted py-3">No courses are currently available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $courses->links() }}
@endsection
