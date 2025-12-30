<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Assessment;
use App\Models\Question;
use App\Models\AssessmentResult;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\InvitedUser;
use Illuminate\Support\Facades\DB;


class AdminController extends Controller
{
    /**
     * Admin Dashboard
     */
    public function inviteUser(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:invited_users,email'
        ]);

        InvitedUser::create([
            'email' => $request->email,
            'invited_by' => auth()->id(),
            'invited_at' => now(),
        ]);

        return back()->with('success', 'User invited successfully');
    }

    /**
     * Show invite user form
     */
    public function showInviteForm()
    {
        return view('admin.users.invite');
    }

    /**
     * Store invited user
     */
    public function storeInvite(Request $request)
    {
        // 1️⃣ Backend validation
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = $request->email;

        // 2️⃣ Check already invited
        if (InvitedUser::where('email', $email)->exists()) {
            return back()->withErrors([
                'email' => 'This email is already invited.'
            ]);
        }

        // 3️⃣ Check already registered user
        if (User::where('email', $email)->exists()) {
            return back()->withErrors([
                'email' => 'This user is already registered.'
            ]);
        }


        // 4️⃣ Store invitation
        InvitedUser::create([
            'email' => $email,
            'invited_by' => auth()->id(),
            'invited_at' => now(),
        ]);

        return redirect()
            ->route('admin.users')
            ->with('success', 'User invited successfully.');
    }
    public function bulkUploadQuestions(Request $request, $assessmentId)
    {
        $request->validate([
            'csv' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('csv');
        $rows = array_map('str_getcsv', file($file->getRealPath()));

        if (count($rows) < 2) {
            return back()->withErrors(['csv' => 'CSV file is empty or invalid.']);
        }

        // Extract header
        $header = array_map('trim', $rows[0]);

        $required = [
            'question',
            'option_a',
            'option_b',
            'option_c',
            'option_d',
            'correct_option',
        ];

        if ($header !== $required) {
            return back()->withErrors([
                'csv' => 'CSV header format is invalid.'
            ]);
        }

        $insertData = [];
        $now = now();

        // Skip header row
        foreach (array_slice($rows, 1) as $index => $row) {

            if (count($row) !== 6) {
                continue; // skip malformed row
            }

            [$question, $a, $b, $c, $d, $correct] = array_map('trim', $row);

            if (!in_array($correct, ['a', 'b', 'c', 'd'])) {
                continue;
            }

            if (!$question || !$a || !$b || !$c || !$d) {
                continue;
            }

            $insertData[] = [
                'assessment_id' => $assessmentId,
                'question'      => $question,
                'option_a'      => $a,
                'option_b'      => $b,
                'option_c'      => $c,
                'option_d'      => $d,
                'correct_option' => $correct,
                'created_at'    => $now,
                'updated_at'    => $now,
            ];
        }

        if (empty($insertData)) {
            return back()->withErrors(['csv' => 'No valid questions found in CSV.']);
        }

        // Bulk insert (FAST & SAFE)
        DB::table('questions')->insert($insertData);

        return redirect()
            ->route('admin.questions', $assessmentId)
            ->with('success', count($insertData) . ' questions uploaded successfully.');
    }

    public function dashboard()
    {
        $totalUsers   = User::count();
        $attempted    = User::whereHas('assessmentResults')->count();
        $pendingUsers = $totalUsers - $attempted;

        $totalTests  = Assessment::count();
        $assessments = Assessment::withCount('results')->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'attempted',
            'pendingUsers',
            'totalTests',
            'assessments'
        ));
    }

    /**
     * Users list (Admin)
     */
    public function users()
    {
        $users = User::where('is_admin', false)   // ✅ exclude admins
            ->withCount([
                'assessmentResults as total_attempts',
                'assessmentResults as completed_attempts' => function ($q) {
                    $q->where('status', 'completed');
                }
            ])
            ->get();

        return view('admin.users', compact('users'));
    }


    /**
     * Enable / Disable user assessment access
     */
    public function toggleUserAccess(User $user)
    {
        // ❌ Never allow admin to be blocked
        if ($user->is_admin) {
            return back()->with('error', 'Admin access cannot be changed.');
        }

        // 🔁 Toggle access
        $user->is_allowed = !$user->is_allowed;
        $user->save();

        return back()->with(
            'success',
            $user->is_allowed
                ? 'User access enabled.'
                : 'User access disabled.'
        );
    }


    /**
     * Show individual user's assessment results
     */
    public function userResults(User $user)
    {
        $results = AssessmentResult::with('assessment')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        return view('admin.user-results', compact('user', 'results'));
    }

    /**
     * Assessments list
     */
    public function assessments()
    {
        $assessments = Assessment::latest()->get();
        return view('admin.assessments.index', compact('assessments'));
    }

    /**
     * Create assessment page
     */
    public function createAssessment()
    {
        return view('admin.assessments.create');
    }

    /**
     * Store assessment
     */
    public function storeAssessment(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration'    => 'required|integer',
        ]);

        Assessment::create($data);

        return redirect()
            ->route('admin.assessments')
            ->with('success', 'Assessment created successfully');
    }

    /**
     * Edit assessment page
     */
    public function editAssessment(Assessment $assessment)
    {
        return view('admin.assessments.edit', compact('assessment'));
    }

    /**
     * Update assessment
     */
    public function updateAssessment(Request $request, Assessment $assessment)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration'    => 'required|integer',
        ]);

        $assessment->update($data);

        return redirect()
            ->route('admin.assessments')
            ->with('success', 'Assessment updated successfully');
    }

    /**
     * Questions list for an assessment
     */
    public function questions(Assessment $assessment)
    {
        $questions = $assessment->questions;
        return view('admin.questions.index', compact('assessment', 'questions'));
    }

    /**
     * Create question page
     */
    public function createQuestion(Assessment $assessment)
    {
        return view('admin.questions.create', compact('assessment'));
    }

    /**
     * Store question
     */
    public function storeQuestion(Request $request, Assessment $assessment)
    {
        $data = $request->validate([
            'question'        => 'required|string',
            'option_a'        => 'required|string',
            'option_b'        => 'required|string',
            'option_c'        => 'required|string',
            'option_d'        => 'required|string',
            'correct_option' => 'required|in:a,b,c,d',
        ]);

        $assessment->questions()->create($data);

        return redirect()
            ->route('admin.questions', $assessment->id)
            ->with('success', 'Question added successfully');
    }

    /**
     * Edit question page
     */
    public function editQuestion(Question $question)
    {
        return view('admin.questions.edit', compact('question'));
    }

    /**
     * Update question
     */
    public function updateQuestion(Request $request, Question $question)
    {
        $data = $request->validate([
            'question'        => 'required|string',
            'option_a'        => 'required|string',
            'option_b'        => 'required|string',
            'option_c'        => 'required|string',
            'option_d'        => 'required|string',
            'correct_option' => 'required|in:a,b,c,d',
        ]);

        $question->update($data);

        return redirect()
            ->route('admin.questions', $question->assessment_id)
            ->with('success', 'Question updated successfully');
    }
    public function viewAssessmentResult(AssessmentResult $result)
    {
        $result->load(['assessment.questions', 'answers']);

        return view('admin.assessments.result', compact('result'));
    }
    public function downloadUsersReport()
    {
        $users = User::where('is_admin', false)
            ->withCount([
                'assessmentResults as total_attempts',
                'assessmentResults as completed_attempts' => function ($q) {
                    $q->where('status', 'completed');
                }
            ])
            ->get();

        $pdf = Pdf::loadView('admin.reports.users', compact('users'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('users-report.pdf');
    }
}
