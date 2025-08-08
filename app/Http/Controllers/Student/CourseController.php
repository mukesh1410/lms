<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user || !$user->isStudent()) abort(403, 'Only students.');

        $courses = Course::withCount('enrollments')->get();
        return view('student.courses.index', compact('courses'));
    }

    public function enroll(Request $request, $courseId)
    {
        $user = $request->user();
        if (!$user || !$user->isStudent()) abort(403, 'Only students.');

        try {
            DB::transaction(function() use ($courseId, $user) {
                $course = Course::where('id', $courseId)->lockForUpdate()->firstOrFail();

                $exists = Enrollment::where('user_id', $user->id)
                                    ->where('course_id', $courseId)
                                    ->exists();
                if ($exists) throw new \Exception('You have already enrolled.');

                $current = Enrollment::where('course_id', $courseId)->count();
                if ($current >= $course->max_seats) throw new \Exception('No seats available.');

                Enrollment::create([
                    'user_id' => $user->id,
                    'course_id' => $courseId,
                ]);
            }, 5);
        } catch (QueryException $qe) {
            return back()->with('error','You have already enrolled.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success','Enrolled successfully.');
    }
}
