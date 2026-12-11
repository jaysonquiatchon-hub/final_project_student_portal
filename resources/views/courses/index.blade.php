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
