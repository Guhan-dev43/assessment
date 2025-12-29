@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm p-4">

        <h2 class="card-title mb-3">All Assessment Attempts</h2>

        @if($results->isEmpty())
            <div class="alert alert-info">
                You have not attempted this assessment yet.
            </div>
        @else
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Assessment</th>
                        <th>Score</th>
                        <th>Total Marks</th>
                        <th>Started At</th>
                        <th>Submitted At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $index => $result)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>{{ $result->assessment->name }}</td>

                            <td>
                                {{ $result->score ?? '—' }}
                            </td>

                            <td>
                                {{ $result->assessment->questions()->count() }}
                            </td>

                            <td>
                                {{ $result->started_at
                                    ? $result->started_at->format('d M Y, H:i')
                                    : '—' }}
                            </td>

                            <td>
                                {{ $result->submitted_at
                                    ? $result->submitted_at->format('d M Y, H:i')
                                    : 'Not Submitted' }}
                            </td>

                            <td>
                                <a href="{{ route('assessment.result', $result->id) }}"
                                   class="btn btn-sm btn-success">
                                    View Result
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <div class="mt-3">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                Back to Dashboard
            </a>
        </div>

    </div>
</div>
@endsection
