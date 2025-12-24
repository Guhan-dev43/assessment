<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Assessment Portal</a>

            <div class="ms-auto d-flex align-items-center">
                <img src={{ Auth::user()->avatar }} class="rounded-circle me-2" width="40" height="40">

                <span class="text-white me-3">
                    {{ Auth::user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5">

        <h2 class="mb-4">Dashboard</h2>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5>Total Tests</h5>
                        <h2>{{ count($tests) }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center shadow-sm text-success">
                    <div class="card-body">
                        <h5>Attended</h5>
                        <h2>{{ collect($tests)->where('status', 'Attended')->count() }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center shadow-sm text-danger">
                    <div class="card-body">
                        <h5>Pending</h5>
                        <h2>{{ collect($tests)->where('status', 'Pending')->count() }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tests Table -->
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">My Tests</h5>
            </div>

            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Test Name</th>
                            <th>Status</th>
                            <th>Score</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tests as $index => $test)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $test['name'] }}</td>
                                <td>
                                    <span class="badge 
                                            {{ $test['status'] === 'Attended' ? 'bg-success' : 'bg-warning' }}">
                                        {{ $test['status'] }}
                                    </span>
                                </td>
                                <td>{{ $test['score'] }}</td>
                                <td>{{ $test['date'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>

</html>