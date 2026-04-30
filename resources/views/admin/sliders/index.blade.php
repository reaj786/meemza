@extends('admin.layouts.main')

@section('title', 'Sliders')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Sliders</h2>
    <a href="{{ route('admin.sliders.create') }}" class="btn btn-primary">Add New Slider</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sliders as $slider)
                <tr>
                    <td>{{ $slider->id }}</td>
                    <td><img src="{{ $slider->image ? asset('storage/' . $slider->image) : 'https://via.placeholder.com/100' }}" width="100"></td>
                    <td>{{ $slider->title }}</td>
                    <td>{{ $slider->order }}</td>
                    <td>
                        <span class="badge bg-{{ $slider->is_active ? 'success' : 'danger' }}">
                            {{ $slider->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="table-action-btns">
                        <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $sliders->links() }}
    </div>
</div>
@endsection