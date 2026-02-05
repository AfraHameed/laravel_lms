@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>{{ $lesson->title }}</h1>
    <p>{{ $lesson->content }}</p>
    <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">Back to Course</a>
</div>
@endsection
