<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAssessmentEligibility
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Check if user has a resume score
        if (!$user->resume_score || $user->resume_score < 30) {
            return redirect()->route('resume.upload')->withErrors([
                'resume' => 'You are not eligible to access assessments yet.'
            ]);
        }

        return $next($request);
    }
}
