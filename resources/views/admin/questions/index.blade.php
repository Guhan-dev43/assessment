@extends('admin.layouts.app')

@section('content')

    <h2>Questions - {{ $assessment->title }}</h2>

    <a href="{{ route('admin.questions.create', $assessment->id) }}" class="btn btn-primary mb-3">+ Add Question</a>
    <form action="{{ route('admin.questions.bulk', $assessment->id) }}" method="POST" enctype="multipart/form-data"
        class="mb-4 d-flex gap-2">
        @csrf

        <input type="file" name="csv" accept=".csv" required class="form-control w-50">

        <button type="submit" class="btn btn-success">
            Upload CSV
        </button>
    </form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif



    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Question</th>
                <th>Correct</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($questions as $q)
                <tr>
                    <td>{{ $q->question }}</td>
                    <td>{{ strtoupper($q->correct_option) }}</td>
                    <td>
                        <a href="{{ route('admin.questions.edit', $q->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

@endsection