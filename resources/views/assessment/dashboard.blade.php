@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Available Assessments</h2>

    @if($assessments->isEmpty())
        <div class="alert alert-info">
            No assessments available at the moment.
        </div>
    @else
        <div class="list-group">
            @foreach($assessments as $assessment)
                <a href="{{ route('assessment.show', $assessment->route_slug) }}"
                   class="list-group-item list-group-item-action">
                    {{ $assessment->name }}
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
