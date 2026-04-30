@extends('admin.layouts.main')

@section('title', 'Add Page')

@section('content')
<h2 class="mb-4">Add New Page</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.pages.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Page Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea name="content" class="form-control" rows="10"></textarea>
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" id="active" checked>
                    <label class="form-check-label" for="active">Active</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save Page</button>
            <a href="{{ route('admin.pages') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection