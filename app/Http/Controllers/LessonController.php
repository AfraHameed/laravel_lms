<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    // Show create form
    public function create(Course $course)
    {
        return view('lessons.create', compact('course'));
    }

    // Store new lesson
    public function store(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        $course->lessons()->create($request->all());

        return redirect()->route('courses.show', $course)
                         ->with('success', 'Lesson created successfully.');
    }

    // Show lesson details
    public function show(Course $course, Lesson $lesson)
    {
        return view('lessons.show', compact('course', 'lesson'));
    }

    // Show edit form
    public function edit(Course $course, Lesson $lesson)
    {
        return view('lessons.edit', compact('course', 'lesson'));
    }

    // Update lesson
    public function update(Request $request, Course $course, Lesson $lesson)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        $lesson->update($request->all());

        return redirect()->route('courses.show', $course)
                         ->with('success', 'Lesson updated successfully.');
    }

    // Delete lesson
    public function destroy(Course $course, Lesson $lesson)
    {
        $lesson->delete();

        return redirect()->route('courses.show', $course)
                         ->with('success', 'Lesson deleted successfully.');
    }
}
