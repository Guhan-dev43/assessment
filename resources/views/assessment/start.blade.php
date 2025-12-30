@extends('layouts.app')

@section('content')

    <style>
        body {
            user-select: none;
            background: #f8f9fa;
        }

        .assessment-card {
            max-width: 900px;
            margin: auto;
        }

        .question-box {
            min-height: 200px;
        }

        .option-label {
            cursor: pointer;
        }

        /* ===== TOP QUESTION JUMP GRID ===== */
        .question-nav {
            display: grid;
            grid-template-columns: repeat(5, 36px);
            gap: 6px;
            justify-content: end;
        }

        .question-nav button {
            width: 36px;
            height: 36px;
            padding: 0;
            font-size: 14px;
            border-radius: 6px;
        }

        /* Active question */
        .question-nav .active {
            background: #0d6efd;
            color: #fff;
            border-color: #0d6efd;
        }

        /* ✅ Answered question */
        .question-nav .answered {
            background: #d1e7dd;
            border-color: #198754;
            color: #198754;
        }

        /* ===== OPTIONS ===== */
        .form-check {
            background: #fff;
            border: 1px solid #e5e7eb;
            padding: 12px 14px;
            border-radius: 6px;
            margin-bottom: 8px;
            cursor: pointer;
        }

        /* Hide radio icon */
        .form-check-input {
            display: none;
        }

        .form-check:hover {
            background: #f8fafc;
        }

        .form-check-input:checked+.form-check-label {
            font-weight: 600;
        }

        .form-check-input:checked+.form-check-label::before {
            content: "✓";
            margin-right: 8px;
            color: #0d6efd;
            font-weight: bold;
        }

        /* ===== FOOTER NAV ===== */
        .nav-footer {
            border-top: 1px solid #e5e7eb;
            padding-top: 12px;
            margin-top: 24px;
        }
    </style>

    <div class="container mt-4">
        <div class="card shadow-sm p-4 assessment-card">

            {{-- TOP BAR --}}
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="mb-1">{{ $assessment->name }}</h5>
                    <small class="text-danger fw-semibold">
                        ⏱ <span id="timer"></span>
                    </small>
                </div>

                {{-- QUESTION JUMPS --}}
                <div class="question-nav">
                    @foreach($questions as $index => $q)
                        <button type="button" class="btn btn-outline-primary btn-sm question-btn" data-index="{{ $index }}">
                            {{ $index + 1 }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- WARNING --}}
            <div id="warningBox" class="alert alert-warning d-none py-2">
                <strong>Warning:</strong>
                <span id="warningMessage"></span>
                (<span id="violationCount">0</span>/3)
            </div>

            <form id="assessmentForm" method="POST" action="{{ route('assessment.submit', $result->id) }}">
                @csrf

                {{-- QUESTIONS --}}
                <div id="questionsContainer">
                    @foreach($questions as $index => $q)
                        <div class="question question-box" data-index="{{ $index }}"
                            style="{{ $index > 0 ? 'display:none;' : '' }}">

                            <p class="fw-semibold mb-3">
                                Q{{ $index + 1 }}. {{ $q->question }}
                            </p>

                            @foreach(['a', 'b', 'c', 'd'] as $option)
                                <div class="form-check">
                                    <input class="form-check-input answer-input" type="radio" name="answers[{{ $q->id }}]"
                                        data-question-id="{{ $q->id }}" value="{{ $option }}" id="q{{ $q->id }}{{ $option }}">

                                    <label class="form-check-label option-label" for="q{{ $q->id }}{{ $option }}">
                                        {{ $q->{'option_' . $option} }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                {{-- FOOTER NAV --}}
                <div class="nav-footer d-flex align-items-center gap-2">
                    <button type="button" id="prevBtn" class="btn btn-outline-secondary btn-sm" disabled>
                        ← Previous
                    </button>

                    <button type="button" id="nextBtn" class="btn btn-primary btn-sm">
                        Next →
                    </button>

                    <button type="submit" id="submitBtn" class="btn btn-success btn-sm" style="display:none;">
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        /* ===== BLOCK BACK ===== */
        history.pushState(null, null, location.href);
        window.onpopstate = () => history.go(1);

        /* ===== QUESTION NAV ===== */
        const questions = document.querySelectorAll('.question');
        const btns = document.querySelectorAll('.question-btn');
        let currentIndex = 0;
        const total = questions.length;

        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');

        function showQuestion(index) {
            questions.forEach((q, i) => {
                q.style.display = i === index ? 'block' : 'none';
            });

            prevBtn.disabled = index === 0;
            nextBtn.style.display = index === total - 1 ? 'none' : 'inline-block';
            submitBtn.style.display = index === total - 1 ? 'inline-block' : 'none';

            btns.forEach(b => b.classList.remove('active'));
            btns[index].classList.add('active');
        }

        prevBtn.onclick = () => currentIndex > 0 && showQuestion(--currentIndex);
        nextBtn.onclick = () => currentIndex < total - 1 && showQuestion(++currentIndex);

        btns.forEach(btn => {
            btn.onclick = () => {
                currentIndex = parseInt(btn.dataset.index);
                showQuestion(currentIndex);
            };
        });

        showQuestion(currentIndex);

        /* ===== TIMER ===== */
        let timeLeft = Math.max(0, parseInt({{ $remainingTime }}));
        let submitted = false;
        const timerDisplay = document.getElementById('timer');

        function renderTimer() {
            const m = Math.floor(timeLeft / 60);
            const s = timeLeft % 60;
            timerDisplay.innerText = m + ':' + (s < 10 ? '0' : '') + s;
        }

        setInterval(() => {
            if (timeLeft <= 0 && !submitted) {
                submitted = true;
                document.getElementById('assessmentForm').submit();
            }
            timeLeft--;
            renderTimer();
        }, 1000);

        renderTimer();

        /* ===== AUTO SAVE + MARK ANSWERED ===== */
        document.querySelectorAll('.answer-input').forEach(input => {
            input.addEventListener('change', function () {

                // ✅ Mark jump button as answered
                const qIndex = this.closest('.question').dataset.index;
                document
                    .querySelector(`.question-btn[data-index="${qIndex}"]`)
                    .classList.add('answered');

                fetch("{{ route('assessment.saveAnswer') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        result_id: {{ $result->id }},
                        question_id: this.dataset.questionId,
                        selected_option: this.value
                    })
                });
            });
        });

        /* ===== RESTORE ANSWERED STATE ON LOAD ===== */
        document.querySelectorAll('.question').forEach(q => {
            if (q.querySelector('input:checked')) {
                document
                    .querySelector(`.question-btn[data-index="${q.dataset.index}"]`)
                    .classList.add('answered');
            }
        });

        /* ===== ANTI CHEAT ===== */
        let violations = 0;
        const MAX = 3;

        const warningBox = document.getElementById('warningBox');
        const warningMessage = document.getElementById('warningMessage');
        const violationCount = document.getElementById('violationCount');

        function registerViolation(msg) {
            if (submitted) return;

            violations++;
            warningMessage.innerText = msg;
            violationCount.innerText = violations;
            warningBox.classList.remove('d-none');

            // ✅ SAVE VIOLATION TO DB
            fetch("{{ route('assessment.violation') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    result_id: {{ $result->id }}
            })
            });

            if (violations >= MAX) {
                submitted = true;
                document.getElementById('assessmentForm').submit();
            }
        }


        document.addEventListener("contextmenu", e => {
            e.preventDefault();
            registerViolation("Right click disabled");
        });

        document.addEventListener("visibilitychange", () => {
            if (document.hidden) registerViolation("Tab switch detected");
        });
    </script>

@endsection