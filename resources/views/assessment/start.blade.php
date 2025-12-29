@extends('layouts.app')

@section('content')

<style>
    /* Disable text selection */
    body {
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }
</style>

<div class="container mt-4">
    <div class="card shadow-sm p-4">

        {{-- Assessment Title --}}
        <h2 class="card-title mb-3">{{ $assessment->name }}</h2>

        {{-- Timer --}}
        <div class="mb-2">
            <strong>Time left:</strong>
            <span id="timer" class="fw-bold text-danger"></span>
        </div>

        {{-- Warning Box --}}
        <div id="warningBox" class="alert alert-warning d-none">
            <strong>Warning:</strong>
            <span id="warningMessage"></span>
            <div class="mt-1">
                Violations: <span id="violationCount">0</span>/3
            </div>
        </div>

        <form id="assessmentForm"
              method="POST"
              action="{{ route('assessment.submit', $result->id) }}">
            @csrf

            {{-- Questions --}}
            <div id="questionsContainer">
                @foreach($questions as $index => $q)
                    <div class="question"
                         data-index="{{ $index }}"
                         style="{{ $index > 0 ? 'display:none;' : '' }}">
                        <p class="mb-2">
                            <strong>Q{{ $index + 1 }}:</strong> {{ $q->question }}
                        </p>

                        @foreach(['a', 'b', 'c', 'd'] as $option)
                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="answers[{{ $q->id }}]"
                                       value="{{ $option }}"
                                       id="q{{ $q->id }}{{ $option }}">
                                <label class="form-check-label"
                                       for="q{{ $q->id }}{{ $option }}">
                                    {{ $q->{'option_' . $option} }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>

            {{-- Navigation --}}
            <div class="mt-4 d-flex justify-content-between">
                <button type="button" id="prevBtn"
                        class="btn btn-secondary" disabled>
                    Previous
                </button>
                <button type="button" id="nextBtn"
                        class="btn btn-primary">
                    Next
                </button>
            </div>

            {{-- Question Jump --}}
            <div class="mt-4">
                <strong>Jump to question:</strong>
                <div id="questionNav" class="mt-2">
                    @foreach($questions as $index => $q)
                        <button type="button"
                                class="btn btn-outline-primary btn-sm question-btn"
                                data-index="{{ $index }}">
                            {{ $index + 1 }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Submit --}}
            <div class="mt-4">
                <button type="submit"
                        id="submitBtn"
                        class="btn btn-success"
                        style="display:none;">
                    Submit Assessment
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const ASSESSMENT_DURATION = {{ $assessment->duration_minutes ?? 15 }};
</script>

<script>
/* ================= QUESTION NAV ================= */

let questions = document.querySelectorAll('.question');
let currentIndex = 0;
let total = questions.length;

let prevBtn = document.getElementById('prevBtn');
let nextBtn = document.getElementById('nextBtn');
let submitBtn = document.getElementById('submitBtn');

function showQuestion(index) {
    questions.forEach((q, i) => {
        q.style.display = i === index ? 'block' : 'none';
    });

    prevBtn.disabled = index === 0;
    nextBtn.style.display = index === total - 1 ? 'none' : 'inline-block';
    submitBtn.style.display = index === total - 1 ? 'inline-block' : 'none';

    document.querySelectorAll('.question-btn').forEach(btn => {
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-outline-primary');
    });

    let active = document.querySelector(
        `.question-btn[data-index="${index}"]`
    );
    active.classList.add('btn-primary');
    active.classList.remove('btn-outline-primary');
}

prevBtn.onclick = () => currentIndex > 0 && showQuestion(--currentIndex);
nextBtn.onclick = () => currentIndex < total - 1 && showQuestion(++currentIndex);

document.querySelectorAll('.question-btn').forEach(btn => {
    btn.onclick = () => {
        currentIndex = parseInt(btn.dataset.index);
        showQuestion(currentIndex);
    };
});

showQuestion(currentIndex);

/* ================= TIMER ================= */

let timeLeft = ASSESSMENT_DURATION * 60;
let timerDisplay = document.getElementById('timer');
let submitted = false;

function updateTimer() {
    let m = Math.floor(timeLeft / 60);
    let s = timeLeft % 60;
    timerDisplay.innerText = `${m}:${s < 10 ? '0' : ''}${s}`;

    if (timeLeft <= 0 && !submitted) {
        autoSubmit("Time expired");
    }
    timeLeft--;
}

updateTimer();
let timerInterval = setInterval(updateTimer, 1000);

/* ================= ANTI CHEAT ================= */

let violations = 0;
const MAX_VIOLATIONS = 3;

const warningBox = document.getElementById('warningBox');
const warningMessage = document.getElementById('warningMessage');
const violationCount = document.getElementById('violationCount');

function showWarning(msg) {
    warningMessage.innerText = msg;
    violationCount.innerText = violations;
    warningBox.classList.remove('d-none');
}

function registerViolation(reason) {
    if (submitted) return;

    violations++;
    showWarning(reason);

    if (violations >= MAX_VIOLATIONS) {
        autoSubmit("Multiple violations");
    }
}

function autoSubmit(reason) {
    if (submitted) return;
    submitted = true;

    alert("Assessment submitted: " + reason);
    document.getElementById('assessmentForm').submit();
}

/* Disable right click */
document.addEventListener("contextmenu", e => {
    e.preventDefault();
    registerViolation("Right click disabled");
});

/* Disable copy/paste */
["copy", "paste", "cut"].forEach(evt => {
    document.addEventListener(evt, e => {
        e.preventDefault();
        registerViolation("Copy/Paste not allowed");
    });
});

/* Block shortcuts */
document.addEventListener("keydown", e => {
    if (
        e.ctrlKey &&
        ["c", "v", "x", "a", "s", "p"].includes(e.key.toLowerCase())
    ) {
        e.preventDefault();
        registerViolation("Keyboard shortcut blocked");
    }

    if (e.key === "F12" || (e.ctrlKey && e.shiftKey && e.key === "I")) {
        e.preventDefault();
        registerViolation("Developer tools detected");
    }
});

/* Tab switch */
document.addEventListener("visibilitychange", () => {
    if (document.hidden) {
        registerViolation("Tab switching detected");
    }
});

/* Window blur */
window.addEventListener("blur", () => {
    registerViolation("Window focus lost");
});
</script>
@endsection
