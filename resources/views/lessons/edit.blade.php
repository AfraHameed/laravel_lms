@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Edit Lesson for "{{ $course->title }}"</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('courses.lessons.update', [$course, $lesson]) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $lesson->title) }}">
        </div>
        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" class="form-control">{{ old('content', $lesson->content) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Lesson</button>
        <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">Back to Course</a>
    </form>
</div>
@endsection
