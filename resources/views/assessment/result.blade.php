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
@endsection
