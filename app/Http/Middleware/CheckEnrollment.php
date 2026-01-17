<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckEnrollment
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $lesson = $request->route('lesson');

        if (!$lesson) {
            return $next($request);
        }

        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $courseId = $lesson->module->course_id;

        $hasEnrollment = $user->enrollments()
            ->where('course_id', $courseId)
            ->where('status', 'completed')
            ->exists();

        if (!$hasEnrollment) {
            return redirect()->route('courses.catalog')
                ->with('error', 'Debes adquirir este curso para acceder al contenido.');
        }

        return $next($request);
    }
}
