@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm p-4">

        {{-- Assessment Title --}}
        <h2 class="card-title mb-3">{{ $assessment->name }}</h2>

        {{-- Timer --}}
        <div class="mb-3">
            <strong>Time left:</strong>
            <span id="timer" class="fw-bold text-danger"></span>
        </div>

        <form id="assessmentForm" method="POST" action="{{ route('assessment.submit', $result->id) }}">
            @csrf

            {{-- Questions --}}
            <div id="questionsContainer">
                @foreach($questions as $index => $q)
                    <div class="question" data-index="{{ $index }}" style="{{ $index > 0 ? 'display:none;' : '' }}">
                        <p class="mb-2">
                            <strong>Q{{ $index + 1 }}:</strong> {{ $q->question }}
                        </p>

                        @foreach(['a', 'b', 'c', 'd'] as $option)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" 
                                       name="answers[{{ $q->id }}]" 
                                       value="{{ $option }}"
                                       id="q{{ $q->id }}{{ $option }}">
                                <label class="form-check-label" for="q{{ $q->id }}{{ $option }}">
                                    {{ $q->{'option_' . $option} }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>

            {{-- Navigation Buttons --}}
            <div class="mt-4 d-flex justify-content-between">
                <button type="button" id="prevBtn" class="btn btn-secondary" disabled>
                    Previous
                </button>

                <button type="button" id="nextBtn" class="btn btn-primary">
                    Next
                </button>
            </div>

            {{-- Question Jump Table --}}
            <div class="mt-4">
                <strong>Jump to question:</strong>
                <div id="questionNav" class="mt-2">
                    @foreach($questions as $index => $q)
                        <button type="button" class="btn btn-outline-primary btn-sm question-btn" data-index="{{ $index }}">
                            {{ $index + 1 }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Submit Button --}}
            <div class="mt-4">
                <button type="submit" id="submitBtn" class="btn btn-success" style="display:none;">
                    Submit Assessment
                </button>
            </div>

        </form>
    </div>
</div>

{{-- Pass timer from DB to JS --}}
<script>
    const ASSESSMENT_DURATION = {{ $assessment->duration_minutes ?? 15 }};
</script>

<script>
/* ================= QUESTION NAVIGATION ================= */

let questions = document.querySelectorAll('.question');
let currentIndex = 0;
let total = questions.length;

let prevBtn = document.getElementById('prevBtn');
let nextBtn = document.getElementById('nextBtn');
let submitBtn = document.getElementById('submitBtn');

function showQuestion(index) {
    questions.forEach((q, i) => {
        q.style.display = (i === index) ? 'block' : 'none';
    });

    prevBtn.disabled = index === 0;
    nextBtn.style.display = index === total - 1 ? 'none' : 'inline-block';
    submitBtn.style.display = index === total - 1 ? 'inline-block' : 'none';

    document.querySelectorAll('.question-btn').forEach(btn => {
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-outline-primary');
    });

    let activeBtn = document.querySelector(`.question-btn[data-index="${index}"]`);
    activeBtn.classList.remove('btn-outline-primary');
    activeBtn.classList.add('btn-primary');
}

prevBtn.onclick = () => {
    if (currentIndex > 0) {
        currentIndex--;
        showQuestion(currentIndex);
    }
};

nextBtn.onclick = () => {
    if (currentIndex < total - 1) {
        currentIndex++;
        showQuestion(currentIndex);
    }
};

document.querySelectorAll('.question-btn').forEach(btn => {
    btn.onclick = () => {
        currentIndex = parseInt(btn.dataset.index);
        showQuestion(currentIndex);
    };
});

showQuestion(currentIndex);

/* ================= TIMER (DB DRIVEN) ================= */

let timeLeft = ASSESSMENT_DURATION * 60; // minutes → seconds
let timerDisplay = document.getElementById('timer');

function updateTimer() {
    let minutes = Math.floor(timeLeft / 60);
    let seconds = timeLeft % 60;

    timerDisplay.innerText = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;

    if (timeLeft <= 0) {
        clearInterval(timerInterval);
        document.getElementById('assessmentForm').submit();
    }

    timeLeft--;
}

updateTimer();
let timerInterval = setInterval(updateTimer, 1000);
</script>
@endsection
