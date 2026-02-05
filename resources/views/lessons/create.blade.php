@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Add Lesson to "{{ $course->title }}"</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('courses.lessons.store', $course) }}">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}">
        </div>
        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" class="form-control">{{ old('content') }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Add Lesson</button>
        <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">Back to Course</a>
    </form>
</div>
@endsection
