@extends('layouts.app')

@section('content')
<h3 class="mb-4">
    Results for {{ $user->name }} ({{ $user->email }})
</h3>

@if($results->isEmpty())
    <div class="alert alert-info">
        This user has not attempted any assessments.
    </div>
@else
<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Assessment</th>
            <th>Score</th>
            <th>Status</th>
            <th>Started At</th>
            <th>Submitted At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($results as $index => $result)
            <tr>
                <td>{{ $index + 1 }}</td>

                <td>{{ $result->assessment->name ?? 'N/A' }}</td>

                <td>{{ $result->score ?? 0 }}</td>

                <td>
                    <span class="badge {{ $result->status === 'completed' ? 'bg-success' : 'bg-warning' }}">
                        {{ ucfirst($result->status) }}
                    </span>
                </td>

                <td>
                    {{ optional($result->started_at)->format('d M Y, h:i A') }}
                </td>

                <td>
                    {{ optional($result->submitted_at)->format('d M Y, h:i A') }}
                </td>

                <td>
                    @if($result->status === 'completed')
                        <a href="{{ route('admin.assessments.result', $result->id) }}"
                           class="btn btn-sm btn-primary">
                            View Assessment
                        </a>
                    @else
                        <span class="text-muted">In Progress</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endif

<a href="{{ route('admin.users') }}" class="btn btn-secondary mt-3">
    ← Back to Users
</a>
@endsection
