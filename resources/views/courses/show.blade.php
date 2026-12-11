@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm rounded-3 p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-muted mb-1">Course details</p>
            <h1 class="h3 fw-bold mb-0">{{ $course->code }} — {{ $course->title }}</h1>
        </div>
        <span class="badge text-bg-{{ $course->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($course->status) }}</span>
    </div>

    <dl class="row">
        <dt class="col-sm-3">Program</dt>
        <dd class="col-sm-9">{{ $course->program?->name ?? 'Unassigned' }}</dd>
        <dt class="col-sm-3">Units</dt>
        <dd class="col-sm-9">{{ $course->units }}</dd>
        <dt class="col-sm-3">Year level</dt>
        <dd class="col-sm-9">{{ $course->year_level }}</dd>
        <dt class="col-sm-3">Semester</dt>
        <dd class="col-sm-9">{{ $course->semester }}</dd>
    </dl>

    <div class="d-flex flex-wrap gap-2 mt-3">
        <a href="{{ route('courses.edit', $course) }}" class="btn btn-outline-primary">Edit course</a>
        @if ($course->status === 'active')
            <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Archive this course? It will be removed from active offerings while its academic history is retained.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">Archive course</button>
            </form>
        @endif
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back to courses</a>
    </div>
</div>
@endsection
