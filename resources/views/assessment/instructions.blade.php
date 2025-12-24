@extends('layouts.app')

@section('content')
    <div class="card shadow-sm p-4">
        <h2 class="card-title mb-3">{{ $assessment->name }}</h2>

        <p>Skills matched:
            <strong>{{ session('matched_count', 0) }}/{{ session('total_skills', 0) }}</strong>
        </p>

        <hr>

        <h5>Assessment Instructions:</h5>
        <ul>
            <li>Duration: 15 minutes</li>
            <li>Once you start, the timer cannot be paused.</li>
            <li>Answer all questions to the best of your ability.</li>
            <li>Click "Submit" when done or when time is up.</li>
        </ul>

        <a href="{{ route('assessment.start', $assessment->id) }}" class="btn btn-primary mt-3">Start Assessment</a>
    </div>
@endsection