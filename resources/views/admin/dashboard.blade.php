@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Header -->
    <h4 class="mb-4 text-muted">Admin Dashboard</h4>

    <!-- Stats -->
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <small class="text-muted">Total Users</small>
                    <h2 class="fw-bold mb-0">{{ $totalUsers }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <small class="text-muted">Attempted</small>
                    <h2 class="fw-bold text-success mb-0">{{ $attempted }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <small class="text-muted">Pending</small>
                    <h2 class="fw-bold text-danger mb-0">{{ $pendingUsers }}</h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Assessments Section -->
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <h6 class="mb-3 text-muted">Assessments Overview</h6>

            @if($assessments->isEmpty())
                <p class="text-muted mb-0">No assessments created yet.</p>
            @else
                <div class="list-group list-group-flush">

                    @foreach($assessments as $assessment)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $assessment->name }}</strong>
                                <div class="small text-muted">
                                    Attempts made by users
                                </div>
                            </div>

                            <span class="badge bg-primary rounded-pill">
                                {{ $assessment->results_count }}
                            </span>
                        </div>
                    @endforeach

                </div>
            @endif

        </div>
    </div>

</div>

@endsection
