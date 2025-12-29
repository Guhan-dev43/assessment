@extends('layouts.app')

@section('content')

<div class="container mt-4">

    @foreach($assessments as $assessment)

        @php
            //fetch the all result of this assessment for the logged in user
            $results = $assessment->results()
                ->where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->get();
        @endphp
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h4 class="card-title">{{ $assessment->name }}</h4>
                <p class="card-text">{{ $assessment->description }}</p>

                @if($results->isEmpty())
                    <a href="{{ route('assessment.start', $assessment->id) }}"
                       class="btn btn-primary">
                        Start Assessment
                    </a>
                @else
                    <a href="{{ route('assessment.results.all', $assessment->id) }}"
                       class="btn btn-secondary">
                        View All Attempts ({{ $results->count() }})
                    </a>
                @endif
            </div>

    @endforeach

</div>

@endsection
