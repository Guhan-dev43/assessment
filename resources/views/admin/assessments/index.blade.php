@extends('admin.layouts.app')

@section('content')

<h2>Assessments</h2>

<a href="{{ route('admin.assessments.create') }}" class="btn btn-primary mb-3">
    + Create Assessment
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Title</th>
            <th>Duration</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($assessments as $assessment)
        <tr>
            <td>{{ $assessment->name }}</td>
            <td>{{ $assessment->duration_minutes }} mins</td>
            <td>
                <a href="{{ route('admin.questions', $assessment->id) }}" class="btn btn-sm btn-info">Edit Questions</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
