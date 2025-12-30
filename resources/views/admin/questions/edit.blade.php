@extends('admin.layouts.app')

@section('content')

<h2>{{ isset($question) ? 'Edit' : 'Add' }} Question</h2>

<form method="POST"
      action="{{ isset($question)
                ? route('admin.questions.update', $question->id)
                : route('admin.questions.store', $assessment->id) }}">
    @csrf

    <div class="mb-2">
        <textarea name="question" class="form-control">{{ $question->question ?? '' }}</textarea>
    </div>

    @foreach(['a','b','c','d'] as $opt)
    <div class="mb-2">
        <input name="option_{{ $opt }}" class="form-control"
               placeholder="Option {{ strtoupper($opt) }}"
               value="{{ $question->{'option_'.$opt} ?? '' }}">
    </div>
    @endforeach

    <div class="mb-3">
        <select name="correct_option" class="form-control">
            @foreach(['a','b','c','d'] as $opt)
            <option value="{{ $opt }}"
                {{ (isset($question) && $question->correct_option === $opt) ? 'selected' : '' }}>
                {{ strtoupper($opt) }}
            </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-success">Save</button>
</form>

@endsection
