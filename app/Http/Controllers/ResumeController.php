<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Assessment;
use App\Services\ResumeTextExtractor;

class ResumeController extends Controller
{
    /**
     * Show resume upload page
     */
    public function showUpload()
    {
        return view('resume.upload');
    }

    /**
     * Handle resume upload & scoring
     */
    public function handleUpload(Request $request, ResumeTextExtractor $extractor)
    {
        // 1️⃣ Validate file
        $request->validate([
            'resume' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // 2️⃣ Store file temporarily
        $file = $request->file('resume');
        $safeName = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());

        $path = $file->storeAs('temp_resumes', $safeName, 'public');
        $fullPath = storage_path('app/public/' . $path);

        if (!file_exists($fullPath)) {
            return back()->withErrors(['resume' => 'File save failed. Please try again.']);
        }

        // 3️⃣ Extract resume text
        $resumeText = strtolower(trim($extractor->extract($fullPath)));

        // Cleanup temp file
        Storage::disk('public')->delete($path);

        if ($resumeText === '') {
            return back()->withErrors(['resume' => 'Unable to read resume content.']);
        }

        // 4️⃣ Match resume with assessments
        $result = $this->matchAssessment($resumeText);

        if (!$result) {
            return back()->withErrors(['resume' => 'No matching assessments found.']);
        }

        // 5️⃣ Calculate score
        $score = round(
            ($result['matched_count'] / max($result['total_skills'], 1)) * 100,
            2
        );

        // 6️⃣ Save score to user
        $user = auth()->user();
        $user->resume_score = $score;
        $user->save();

        // 7️⃣ Enforce score rule
        if ($score < 30) {
            return redirect()
                ->route('resume.upload')
                ->with('error', 'Your resume score is too low to take the assessment.');
        }

        // 8️⃣ Success → go to dashboard (assessment access via middleware)
        return redirect()
            ->route('dashboard')
            ->with('success', 'Resume uploaded successfully. You may now take the assessment.');
    }

    /**
     * Find best matching assessment
     */
    private function matchAssessment(string $resumeText): ?array
    {
        $bestMatch = null;
        $highestMatch = 0;

        // Load assessments with skills
        $assessments = Assessment::with('skills')->get();

        foreach ($assessments as $assessment) {

            if ($assessment->skills->isEmpty()) {
                continue;
            }

            $matched = 0;

            foreach ($assessment->skills as $skill) {
                if (stripos($resumeText, strtolower($skill->skill_name)) !== false) {
                    $matched++;
                }
            }

            if ($matched > $highestMatch) {
                $highestMatch = $matched;
                $bestMatch = [
                    'assessment'     => $assessment,
                    'matched_count'  => $matched,
                    'total_skills'   => $assessment->skills->count(),
                ];
            }
        }

        return $bestMatch;
    }
}
