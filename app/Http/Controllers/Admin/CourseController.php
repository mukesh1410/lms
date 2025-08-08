<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::withCount('enrollments')->get();
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_seats' => 'required|integer|min:1',
        ]);

        Course::create($data);
        return redirect()->route('admin.courses.index')->with('success','Course created.');
    }

    public function enrollments($id)
    {
        $course = Course::with('students')->findOrFail($id);
        return view('admin.courses.enrollments', compact('course'));
    }
}
