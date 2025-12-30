<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Assessment Result</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th, td {
            border: 1px solid #444;
            padding: 6px;
            vertical-align: top;
        }

        th {
            background: #f2f2f2;
        }

        .option {
            padding: 6px;
            margin-bottom: 4px;
            border: 1px solid #ccc;
        }

        .correct {
            background-color: #d4edda; /* green */
            border-color: #28a745;
            font-weight: bold;
        }

        .wrong {
            background-color: #f8d7da; /* red */
            border-color: #dc3545;
            font-weight: bold;
        }

        .correct-not-selected {
            border: 2px solid #28a745;
        }

        .not-answered {
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>

<h2>Assessment Result</h2>

<table>
    <tr>
        <th>User</th>
        <td>{{ $result->user->name }}</td>
    </tr>
    <tr>
        <th>Assessment</th>
        <td>{{ $result->assessment->name }}</td>
    </tr>
    <tr>
        <th>Score</th>
        <td>{{ $result->score }} / {{ $totalMarks }}</td>
    </tr>
    <tr>
        <th>Resume Score</th>
        <td>{{ $result->user->resume_score ?? 'N/A' }}%</td>
    </tr>
</table>

<h3>Questions & Answers</h3>

@foreach($result->assessment->questions as $index => $question)

@php
    $answer = $result->answers->firstWhere('question_id', $question->id);
    $selected = $answer?->selected_option;
@endphp

<table>
    <tr>
        <th colspan="2">
            Q{{ $index + 1 }}. {{ $question->question }}
        </th>
    </tr>
    <tr>
        <td colspan="2">

            @foreach(['a','b','c','d'] as $opt)
                @php
                    $optionText = $question->{'option_' . $opt};
                    $isCorrect = $opt === $question->correct_option;
                    $isSelected = $opt === $selected;

                    $class = 'option';

                    if ($isSelected && $isCorrect) {
                        $class .= ' correct';
                    } elseif ($isSelected && !$isCorrect) {
                        $class .= ' wrong';
                    } elseif (!$isSelected && $isCorrect) {
                        $class .= ' correct-not-selected';
                    }
                @endphp

                <div class="{{ $class }}">
                    <strong>{{ strtoupper($opt) }}.</strong> {{ $optionText }}
                    @if(!$selected)
                        <span class="not-answered">(Not Answered)</span>
                    @endif
                </div>
            @endforeach

        </td>
    </tr>
</table>

@endforeach

</body>
</html>
