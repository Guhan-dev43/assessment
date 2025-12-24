@extends('layouts.app')

@section('content')
<div class="card shadow-sm p-4 mx-auto" style="max-width: 600px;">
    <h2 class="card-title mb-4 text-center">General Skill Assessment</h2>

    @if(session()->has('matched_count') && session()->has('total_skills'))
        @php
            $matched = session('matched_count');
            $total = session('total_skills');
            $percentage = $total > 0 ? round(($matched / $total) * 100) : 0;
        @endphp

        <p class="card-text mb-2">
            <strong>Skills matched:</strong> {{ $matched }} / {{ $total }}
        </p>

        <p class="card-text mb-3">
            <strong>Match Percentage:</strong> {{ $percentage }}%
        </p>

        {{-- Bootstrap Progress Bar --}}
        <div class="progress mb-3" style="height: 25px;">
            <div class="progress-bar 
                        @if($percentage >= 75) bg-success
                        @elseif($percentage >= 50) bg-info
                        @elseif($percentage >= 25) bg-warning
                        @else bg-danger
                        @endif" 
                 role="progressbar" 
                 style="width: {{ $percentage }}%;" 
                 aria-valuenow="{{ $percentage }}" 
                 aria-valuemin="0" 
                 aria-valuemax="100">
                {{ $percentage }}%
            </div>
        </div>

    @else
        <p class="card-text text-muted text-center">No skill matching data available.</p>
    @endif

    <div class="text-center">
        <a href="{{ route('resume.upload') }}" class="btn btn-primary mt-3">Upload Another Resume</a>
    </div>
</div>
@endsection
