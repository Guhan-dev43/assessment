@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="card shadow-sm p-4">
            <h2 class="card-title mb-3">Assessment Result</h2>

            <table class="table table-bordered">
                <tbody>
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
                        <th>Violations</th>
                        <td>
                            @if($result->violations_count > 0)
                                <span class="badge bg-danger">
                                    {{ $result->violations_count }}
                                </span>
                            @else
                                <span class="badge bg-success">0</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th>Resume Score</th>
                        <td>{{ $result->user->resume_score ?? 'N/A' }}%</td>
                    </tr>
                    <tr>
                        <th>Started At</th>
                        <td>{{ $result->started_at ? $result->started_at->format('d M Y H:i') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Submitted At</th>
                        <td>{{ $result->submitted_at ? $result->submitted_at->format('d M Y H:i') : 'N/A' }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-3">
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Back to Dashboard</a>
            </div>
        </div>
    </div>

    <!-- ================= DISABLE BACK BUTTON ================= -->
    <script>
        // Push a new state to history to block back
        history.pushState(null, null, location.href);

        window.onpopstate = function () {
            // Keep user on the same page
            history.go(1);
        };

        // Optional: prevent refresh/back navigation warnings
        window.addEventListener("beforeunload", function (e) {
            e.preventDefault();
            e.returnValue = '';
        });
    </script>
@endsection