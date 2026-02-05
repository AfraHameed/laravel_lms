@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">All Courses</h2>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Create Course</a>
    </div>

    <!-- Courses Grid -->
    <div class="row">
        @foreach($courses as $course)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0" style="border-radius: 12px; transition: transform 0.3s;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">{{ $course->title }}</h5>
                        <p class="card-text text-muted mb-4">{{ Str::limit($course->description, 120) }}</p>

                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-primary btn-sm flex-fill">View Details</a>
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-secondary btn-sm flex-fill">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="flex-fill">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm w-100" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>


@endsection
