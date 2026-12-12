@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <h1 class="mb-0">Students</h1>
</div>

<form method="GET" action="{{ route('students.index') }}" class="row g-2 mb-3">
    <div class="col-md-6">
        <label for="student-search" class="visually-hidden">Search students</label>
        <input
            id="student-search"
            name="search"
            value="{{ $search }}"
            class="form-control"
            placeholder="Search name, student number, or email"
            data-live-search
        >
    </div>

    <div class="col-md-3">
        <label for="student-status" class="visually-hidden">Filter by status</label>
        <select id="student-status" name="status" class="form-select">
            <option value="">All statuses</option>

            @foreach (['active' => 'Active', 'inactive' => 'Inactive', 'dropped' => 'Dropped'] as $value => $label)
                <option value="{{ $value }}" @selected($status === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Search</button>

        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
            Clear
        </a>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped bg-white align-middle">
        <thead>
            <tr>
                <th>Student No.</th>
                <th>Name</th>
                <th>Email</th>
                <th>Program</th>
                <th>Year</th>
                <th>Status</th>
                <th>Registered</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->student_number }}</td>
                    <td>{{ $student->full_name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->program?->code ?? 'N/A' }}</td>
                    <td>{{ $student->year_level }}</td>

                    <td>
                        <span class="badge text-bg-{{ $student->status === 'active' ? 'success' : ($student->status === 'dropped' ? 'danger' : 'secondary') }}">
                            {{ ucfirst($student->status) }}
                        </span>
                    </td>

                    <td>{{ $student->created_at?->format('M j, Y') ?? '—' }}</td>

                    <td class="text-end text-nowrap">
                        @can('view', $student)
                            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-primary">View</a>
                        @endcan

                        @can('update', $student)
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        @endcan

                        @can('delete', $student)
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#delete-student-modal-{{ $student->id }}"
                                aria-label="Permanently delete {{ $student->full_name }}"
                                title="Delete student permanently"
                            >
                                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m5 4v6m4-6v6" />
                                </svg>
                            </button>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-3">
                        No students match your search.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@foreach ($students as $student)
    @can('delete', $student)
        <div
            class="modal fade"
            id="delete-student-modal-{{ $student->id }}"
            tabindex="-1"
            aria-labelledby="delete-student-modal-label-{{ $student->id }}"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="delete-student-modal-label-{{ $student->id }}">
                            Delete student permanently?
                        </h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>
                            Are you sure you want to permanently delete
                            <strong>{{ $student->full_name }}</strong>?
                        </p>
                        <p class="mb-0">
                            Their enrollment history and course links will also be deleted.
                            This action cannot be undone.
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <form action="{{ route('students.destroy', $student) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete permanently</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan
@endforeach

{{ $students->links() }}
@endsection