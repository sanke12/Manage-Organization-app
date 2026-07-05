@extends('layouts.app')

@section('title', 'Edit Organization')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Edit Organization</h3>
    <a href="{{ route('organizations.index') }}" class="btn btn-outline-secondary">&larr; Back to List</a>
</div>

<div class="card">
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('organizations.update', $organization) }}">
            @csrf
            @method('PUT')
            @include('organizations._form', ['organization' => $organization])

            <button type="submit" class="btn btn-primary">Update Organization</button>
        </form>
    </div>
</div>
@endsection
