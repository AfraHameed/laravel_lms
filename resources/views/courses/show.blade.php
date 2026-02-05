@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>{{ $course->title }}</h1>
    <p>{{ $course->description }}</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('courses.lessons.create', $course) }}" class="btn btn-primary mb-3">Add Lesson</a>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary mb-3">Back to Courses</a>

    <h3>Lessons</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($course->lessons as $lesson)
                <tr>
                    <td>{{ $lesson->title }}</td>
                    <td>
                        <a href="{{ route('courses.lessons.show', [$course, $lesson]) }}" class="btn btn-sm btn-info">View Lesson </a>
                        <a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this lesson?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
