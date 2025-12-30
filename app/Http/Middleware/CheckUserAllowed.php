<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUserAllowed
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();

        // Admin bypass
        if ($user && $user->isAdmin()) {
            return $next($request);
        }

        // Must be invited & allowed
        if (!$user || !$user->is_allowed) {
            abort(403, 'You are not allowed to take this assessment.');
        }

        // Resume not uploaded yet
        if (is_null($user->resume_score)) {
            return redirect()
                ->route('resume.upload')
                ->with('error', 'Please upload your resume before taking the assessment.');
        }

        // Resume score too low
        if ($user->resume_score < 30) {
            return redirect()
                ->route('resume.upload')
                ->with('error', 'Your resume score is too low to take the assessment.');
        }

        return $next($request);
    }
}
