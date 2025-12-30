@extends('admin.layouts.app')

@section('content')

<h2>{{ isset($assessment) ? 'Edit' : 'Create' }} Assessment</h2>

<form method="POST"
      action="{{ isset($assessment)
                ? route('admin.assessments.update', $assessment->id)
                : route('admin.assessments.store') }}">
    @csrf

    <div class="mb-3">
        <label>Title</label>
        <input name="title" class="form-control"
               value="{{ $assessment->title ?? '' }}">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ $assessment->description ?? '' }}</textarea>
    </div>

    <div class="mb-3">
        <label>Duration (minutes)</label>
        <input type="number" name="duration" class="form-control"
               value="{{ $assessment->duration ?? '' }}">
    </div>

    <button class="btn btn-success">Save</button>
</form>

@endsection
