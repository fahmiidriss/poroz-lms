<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Course;

class EnsureCourseAccess
{
    public function handle(Request $request, Closure $next)
    {
        $course = $request->route('course');
        if (!$course instanceof Course) {
            $course = Course::findOrFail($course);
        }

        if (!auth()->user()->isEnrolledIn($course)) {
            return redirect()->route('courses.show', $course)
                             ->with('error', 'Kamu belum memiliki akses ke kursus ini. Silakan beli terlebih dahulu.');
        }
        return $next($request);
    }
}