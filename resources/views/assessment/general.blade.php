@extends('layouts.app')

@section('content')
<div class="card shadow-sm p-4">
    <h2 class="card-title mb-3">General Assessment</h2>
    <p class="card-text">No specific keywords matched your resume. This is the fallback assessment.</p>
    <a href="{{ route('resume.upload') }}" class="btn btn-primary mt-3">Upload Another Resume</a>
</div>
@endsection
