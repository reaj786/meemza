@extends('admin.layouts.main')

@section('title', 'Add Category')

@section('content')
<h2 class="mb-4">Add New Category</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Or enter image URL</small>
                <input type="text" name="image_url" class="form-control mt-2" placeholder="https://example.com/image.jpg">
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_featured" class="form-check-input" id="featured">
                    <label class="form-check-label" for="featured">Featured Category</label>
                </div>
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" id="active" checked>
                    <label class="form-check-label" for="active">Active</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save Category</button>
            <a href="{{ route('admin.categories') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection