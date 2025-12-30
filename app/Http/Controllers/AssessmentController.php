<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Assessment;
use App\Models\Question;
use App\Models\AssessmentResult;
use App\Models\AssessmentAnswer;


class AssessmentController extends Controller
{
    /**
     * USER DASHBOARD
     */
    public function dashboard()
    {
        $userId = auth()->id();

        $assessments = Assessment::with(['results' => function ($q) use ($userId) {
            $q->where('user_id', $userId)
                ->orderByDesc('created_at');
        }])->get();

        $ongoing = AssessmentResult::where('user_id', $userId)
            ->where('status', 'in_progress')
            ->first();

        return view('assessment.dashboard', compact('assessments', 'ongoing'));
    }

    /**
     * ASSESSMENT LIST
     */
    public function index()
    {
        $assessments = Assessment::all();
        return view('assessment.index', compact('assessments'));
    }

    public function show($id)
    {
        $assessment = Assessment::findOrFail($id);
        return view('assessment.show', compact('assessment'));
    }

    public function instructions($id)
    {
        $assessment = Assessment::with('skills')->findOrFail($id);
        return view('assessment.instructions', compact('assessment'));
    }

    public function start($id)
    {
        $user = auth()->user();
        $assessment = Assessment::findOrFail($id);

        $completed = AssessmentResult::where('user_id', $user->id)
            ->where('assessment_id', $id)
            ->where('status', 'completed')
            ->first();

        if ($completed) {
            return redirect()->route('assessment.result', $completed->id);
        }

        $result = AssessmentResult::where('user_id', $user->id)
            ->where('assessment_id', $id)
            ->where('status', 'in_progress')
            ->first();

        if (!$result) {
            $result = AssessmentResult::create([
                'user_id'       => $user->id,
                'assessment_id' => $assessment->id,
                'started_at'    => now(),
                'status'        => 'in_progress',
            ]);
        }

        $totalSeconds   = (int) $assessment->duration_minutes * 60;
        $elapsedSeconds = (int) $result->started_at->diffInSeconds(now());
        $remainingTime  = max($totalSeconds - $elapsedSeconds, 0);

        if ($remainingTime <= 0) {
            return $this->forceSubmit($result);
        }

        $result->update([
            'last_activity_at' => now(),
        ]);

        $questions = Question::where('assessment_id', $id)->get();

        return view('assessment.start', compact(
            'assessment',
            'result',
            'questions',
            'remainingTime'
        ));
    }
    public function recordViolation(Request $request)
    {
        $request->validate([
            'result_id' => 'required|exists:assessment_results,id',
        ]);

        $result = AssessmentResult::where('id', $request->result_id)
            ->where('user_id', auth()->id())
            ->where('status', 'in_progress')
            ->first();

        if ($result) {
            $result->increment('violations_count');
        }

        return response()->json(['success' => true]);
    }


    public function saveAnswer(Request $request)
    {
        $request->validate([
            'result_id'       => 'required|exists:assessment_results,id',
            'question_id'     => 'required|exists:questions,id',
            'selected_option' => 'required|in:a,b,c,d',
        ]);

        $result = AssessmentResult::where('id', $request->result_id)
            ->where('user_id', Auth::id())
            ->where('status', 'in_progress')
            ->firstOrFail();

        $question = Question::findOrFail($request->question_id);

        AssessmentAnswer::updateOrCreate(
            [
                'assessment_result_id' => $result->id,
                'question_id'          => $question->id,
            ],
            [
                'selected_option' => $request->selected_option,
                'is_correct'      => $request->selected_option === $question->correct_option,
                'answered_at'     => now(),
            ]
        );

        return response()->json(['success' => true]);
    }

    public function submit(Request $request, $resultId)
    {
        $result = AssessmentResult::where('id', $resultId)
            ->where('user_id', Auth::id())
            ->where('status', 'in_progress')
            ->firstOrFail();

        return $this->forceSubmit($result);
    }

    public function result($id)
    {
        $result = AssessmentResult::with(['assessment', 'answers.question'])
            ->where('id', $id)
            ->when(!auth()->user()->isAdmin(), function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->firstOrFail();

        $totalMarks = $result->assessment->questions()->count();

        return view('assessment.result', compact('result', 'totalMarks'));
    }

    public function allResults($assessmentId)
    {
        $results = AssessmentResult::with('assessment')
            ->where('assessment_id', $assessmentId)
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('assessment.all-results', compact('results'));
    }

    public function downloadResult($id)
    {
        $result = AssessmentResult::with([
            'user',
            'assessment.questions',   // ✅ load ALL questions
            'answers'                 // user answers
        ])
            ->findOrFail($id);

        $totalMarks = $result->assessment->questions->count();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'admin.assessments.result-pdf',
            compact('result', 'totalMarks')
        )->setPaper('a4', 'portrait');

        return $pdf->download('assessment-result-' . $result->id . '.pdf');
    }


    protected function forceSubmit(AssessmentResult $result)
    {
        if ($result->status === 'completed') {
            return redirect()->route('assessment.result', $result->id);
        }

        $answers = AssessmentAnswer::where('assessment_result_id', $result->id)->get();
        $score = $answers->where('is_correct', true)->count();

        $result->update([
            'score'        => $score,
            'submitted_at' => now(),
            'status'       => 'completed',
        ]);

        return redirect()->route('assessment.result', $result->id);
    }
}
