<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Users Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #444;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f0f0f0;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

<h2>User Assessment Report</h2>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Resume Score</th>
            <th>Total Attempts</th>
            <th>Completed</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $index => $user)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td class="text-center">{{ $user->resume_score ?? 'N/A' }}%</td>
                <td class="text-center">{{ $user->total_attempts }}</td>
                <td class="text-center">{{ $user->completed_attempts }}</td>
                <td class="text-center">
                    {{ $user->can_attempt ? 'Active' : 'Blocked' }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
