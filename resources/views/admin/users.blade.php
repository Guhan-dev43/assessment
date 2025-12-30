@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Users</h3>

        <a href="{{ route('admin.users.report') }}" class="btn btn-sm btn-outline-primary">
            Download Users Report (PDF)
        </a>
        <a href="{{ route('admin.users.invite.form') }}" class="btn btn-sm btn-success">
            + Invite User
        </a>

    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Resume Score</th>
                <th>Total Attempts</th>
                <th>Violations</th>
                <th>Completed</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $index => $user)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->resume_score ?? 'N/A' }}%</td>
                    <td>{{ $user->total_attempts }}</td>
                    <td>
                        @if($user->violations_count > 0)
                            <span class="badge bg-danger">
                                {{ $user->violations_count }}
                            </span>
                        @else
                            <span class="badge bg-success">0</span>
                        @endif
                    </td>

                    <td>{{ $user->completed_attempts }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.toggle', $user->id) }}">
                            @csrf

                            <button type="submit" class="btn btn-sm {{ $user->is_allowed ? 'btn-success' : 'btn-danger' }}">
                                {{ $user->is_allowed ? 'Allowed' : 'Blocked' }}
                            </button>
                        </form>
                    </td>
                    <td>
                        <a href="{{ route('admin.user.results', $user->id) }}" class="btn btn-sm btn-primary">
                            View Results
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection