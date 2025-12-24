<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Assessment;
use App\Services\ResumeTextExtractor;

class ResumeController extends Controller
{
    public function showUpload()
    {
        return view('resume.upload');
    }

    public function handleUpload(Request $request, ResumeTextExtractor $extractor)
    {
        // 1️⃣ Validate
        $request->validate([
            'resume' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // 2️⃣ Store file safely
        $file = $request->file('resume');
        $safeName = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());

        $path = $file->storeAs('temp_resumes', $safeName, 'public');
        $fullPath = storage_path('app/public/' . $path);

        if (!file_exists($fullPath)) {
            return back()->withErrors(['resume' => 'File save failed']);
        }

        // 3️⃣ Extract text
        $resumeText = strtolower(trim($extractor->extract($fullPath)));

        Storage::delete($path); // cleanup immediately

        if ($resumeText === '') {
            return back()->withErrors(['resume' => 'Resume unreadable']);
        }

        // 4️⃣ Match skills
        $result = $this->matchAssessment($resumeText);
        // dd($result);

        if (!$result) {
            return back()->withErrors(['resume' => 'No assessments found']);
        }
        $user = auth()->user();
        $user->resume_score = round(($result['matched_count'] / $result['total_skills']) * 100, 2);
        $user->save();


        // 5️⃣ Redirect with result
        return redirect()
            ->route('assessment.instructions', $result['assessment']->id)
            ->with('matched_count', $result['matched_count'])
            ->with('total_skills', $result['total_skills']);
    }

    private function matchAssessment(string $resumeText): ?array
    {
        $bestMatch = null;
        $highestMatch = 0;

        // Eager load skills for better performance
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
                    'assessment' => $assessment,
                    'matched_count' => $matched,
                    'total_skills' => $assessment->skills->count(),
                ];
            }
        }

        return $bestMatch;
    }
}
