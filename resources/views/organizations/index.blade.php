@extends('layouts.app')

@section('title', 'Manage Organizations')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Manage Organizations</h3>
    <a href="{{ route('organizations.create') }}" class="btn btn-primary">+ Create Organization</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('organizations.index') }}" class="row g-2">
            <div class="col-sm-8">
                <input type="text" name="search" value="{{ $search }}" class="form-control"
                       placeholder="Search by organization name...">
            </div>
            <div class="col-sm-4">
                <button type="submit" class="btn btn-outline-secondary w-100">Search</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($organizations as $organization)
                    <tr>
                        <td>{{ $organization->id }}</td>
                        <td>{{ $organization->name }}</td>
                        <td>{{ $organization->email ?? '—' }}</td>
                        <td>{{ $organization->phone ?? '—' }}</td>
                        <td>{{ $organization->address ?? '—' }}</td>
                        <td class="text-end">
                            <a href="{{ route('organizations.edit', $organization) }}"
                               class="btn btn-sm btn-outline-primary">Edit</a>

                            <form action="{{ route('organizations.destroy', $organization) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this organization?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No organizations found. Click "Create Organization" to add one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $organizations->links() }}
</div>
@endsection
