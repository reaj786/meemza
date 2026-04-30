@extends('admin.layouts.main')

@section('title', 'Courier')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Courier</h2>
    <a href="{{ route('admin.couriers.create') }}" class="btn btn-primary">Add New Courier</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Courier Name</th>
                    <th>City Available</th>
                    <th>Zone Available</th>
                    <th>Courier Charge</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($couriers as $courier)
                <tr>
                    <td>{{ $courier->id }}</td>
                    <td>{{ $courier->name }}</td>
                    <td>{{ $courier->cities_available ?? '-' }}</td>
                    <td>{{ $courier->zones_available ?? '-' }}</td>
                    <td>৳ {{ number_format($courier->charge, 0) }}</td>
                    <td>
                        <span class="badge bg-{{ $courier->is_active ? 'success' : 'danger' }}">
                            {{ $courier->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="table-action-btns">
                        <a href="{{ route('admin.couriers.edit', $courier->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('admin.couriers.destroy', $courier->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">No couriers found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $couriers->links() }}
    </div>
</div>
@endsection