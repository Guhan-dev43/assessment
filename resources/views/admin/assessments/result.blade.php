@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h3>{{ $result->assessment->name }}</h3>
        <p class="text-muted">
            Candidate Score:
            <strong>{{ $result->score }}</strong> /
            {{ $result->assessment->questions->count() }}
        </p>
    </div>
    <div class="mt-3 d-flex gap-2">
        <a href="{{ route('dashboard') }}" class="btn btn-primary">
            Back to Dashboard
        </a>

        <a href="{{ route('assessment.result.download', $result->id) }}" class="btn btn-outline-success">
            Download Result
        </a>
    </div>


    @foreach($result->assessment->questions as $index => $question)
        @php
            $answer = $result->answers->firstWhere('question_id', $question->id);
            $selected = $answer->selected_option ?? null;
            $correct = $question->correct_option;
        @endphp

        <div class="card mb-4">
            <div class="card-body">
                <h6 class="mb-3">
                    Q{{ $index + 1 }}. {{ $question->question }}
                </h6>

                @foreach(['a', 'b', 'c', 'd'] as $opt)
                    @php
                        $isCorrect = $opt === $correct;
                        $isSelected = $opt === $selected;

                        $class = '';
                        if ($isCorrect)
                            $class = 'border-success bg-success-subtle';
                        if ($isSelected && !$isCorrect)
                            $class = 'border-danger bg-danger-subtle';
                    @endphp

                    <div class="border rounded p-2 mb-2 {{ $class }}">
                        <strong>{{ strtoupper($opt) }}.</strong>
                        {{ $question->{'option_' . $opt} }}

                        @if($isSelected)
                            <span class="badge bg-primary ms-2">
                                Selected
                            </span>
                        @endif

                        @if($isCorrect)
                            <span class="badge bg-success ms-2">
                                Correct
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <a href="{{ route('admin.users') }}" class="btn btn-secondary">
        ← Back to Users
    </a>
@endsection