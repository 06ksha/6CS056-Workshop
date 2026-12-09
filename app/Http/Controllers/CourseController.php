<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $courses = Course::query()
            ->where('user_id', $request->user()->id)
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
            ->orderBy('id')
            ->get();

        return view('courses.index', compact('courses', 'search'));
    }

    public function search(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $courses = Course::query()
            ->where('user_id', $request->user()->id)
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
            ->orderBy('id')
            ->get();

        return response()->json(['courses' => $courses]);
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['is_active'] = $request->boolean('is_active');

        Course::create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    public function show(Request $request, Course $course)
    {
        abort_unless($course->user_id === $request->user()->id, 403);
        return view('courses.show', compact('course'));
    }

    public function edit(Request $request, Course $course)
    {
        abort_unless($course->user_id === $request->user()->id, 403);
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        abort_unless($course->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $course->update($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Request $request, Course $course)
    {
        abort_unless($course->user_id === $request->user()->id, 403);
        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}