<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assessment;
use App\Models\Question;
use App\Models\AssessmentResult;
use Illuminate\Support\Facades\Auth;

class AssessmentController extends Controller
{
    /**
     * Show all assessments (dashboard)
     */
    public function index()
    {
        $assessments = Assessment::all();
        return view('assessment.dashboard', compact('assessments'));
    }

    /**
     * Show a single assessment details (optional)
     */
    public function show($id)
    {
        $assessment = Assessment::findOrFail($id);
        return view('assessment.show', compact('assessment'));
    }

    /**
     * Show instructions before starting the assessment
     */
    public function instructions($id)
    {
        $assessment = Assessment::with('skills')->findOrFail($id);

        // Store previous URL to redirect back after result if needed
        session(['after_assessment' => url()->previous()]);

        return view('assessment.instructions', compact('assessment'));
    }

    /**
     * Start the assessment: create result entry and fetch questions
     */
    public function start($id)
    {
        $user = auth()->user();

        // ✅ Restrict access if resume not uploaded or score too low
        if (!$user->resume_score || $user->resume_score < 30) { // threshold example
            return redirect()->route('resume.upload')
                ->withErrors(['resume' => 'You must upload a resume and meet the minimum score to access assessments.']);
        }

        $assessment = Assessment::findOrFail($id);

        // ALWAYS create a new attempt
        $result = AssessmentResult::create([
            'user_id'       => $user->id,
            'assessment_id' => $assessment->id,
            'started_at'    => now(),
        ]);

        $questions = Question::where('assessment_id', $id)->get();

        return view('assessment.start', compact('assessment', 'result', 'questions'));
    }

    /**
     * Submit the assessment answers
     */
    public function submit(Request $request, $resultId)
    {
        $result = AssessmentResult::where('id', $resultId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $questions = Question::where('assessment_id', $result->assessment_id)->get();
        $score = 0;

        foreach ($questions as $question) {
            if ($request->input('answers.' . $question->id) === $question->correct_option) {
                $score++;
            }
        }

        $result->update([
            'score'        => $score,
            'submitted_at' => now(),
        ]);

        // Redirect back to previous page if stored, otherwise show result page
        $redirectTo = session('after_assessment', route('assessment.result', $result->id));
        return redirect($redirectTo);
    }

    /**
     * Show assessment result for the user
     */
    public function result($id)
    {
        $result = AssessmentResult::with('user', 'assessment')->findOrFail($id);

        // 🔥 Calculate total marks dynamically from questions
        $totalMarks = $result->assessment
            ->questions()
            ->count();

        return view('assessment.result', compact('result', 'totalMarks'));
    }
}