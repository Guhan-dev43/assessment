@extends('layouts.app')

@section('content')

<div class="container mt-4">

    {{-- 🔔 CONTINUE ASSESSMENT --}}
    @if($ongoing)
        <div class="alert alert-warning d-flex justify-content-between align-items-center mb-4">
            <div>
                <strong>Assessment in progress</strong><br>
                You have an unfinished assessment. Continue where you left off.
            </div>
            <a href="{{ route('assessment.start', $ongoing->assessment_id) }}"
               class="btn btn-warning">
                Continue Assessment
            </a>
        </div>
    @endif

    {{-- 📋 ALL ASSESSMENTS --}}
    @foreach($assessments as $assessment)

        @php
            $results = $assessment->results;
            $completedCount = $results->where('status', 'completed')->count();
            $hasInProgress  = $results->where('status', 'in_progress')->count() > 0;
        @endphp

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h4 class="card-title">{{ $assessment->name }}</h4>
                <p class="card-text">{{ $assessment->description }}</p>

                {{-- ACTION BUTTONS --}}
                @if($hasInProgress)
                    <a href="{{ route('assessment.start', $assessment->id) }}"
                       class="btn btn-warning">
                        Continue Assessment
                    </a>

                @elseif($completedCount > 0)
                    <a href="{{ route('assessment.results.all', $assessment->id) }}"
                       class="btn btn-secondary">
                        View All Attempts ({{ $completedCount }})
                    </a>

                @else
                    <a href="{{ route('assessment.start', $assessment->id) }}"
                       class="btn btn-primary">
                        Start Assessment
                    </a>
                @endif
            </div>
        </div>

    @endforeach

</div>

@endsection
