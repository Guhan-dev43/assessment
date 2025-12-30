@extends('layouts.app')

@section('content')
<div class="container">

    <h4 class="mb-4">Invite User</h4>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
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

    <form method="POST" action="{{ route('admin.users.invite.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">User Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="example@gmail.com"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Invite User
        </button>

        <a href="{{ route('admin.users') }}" class="btn btn-secondary">
            Cancel
        </a>
    </form>

</div>
@endsection
