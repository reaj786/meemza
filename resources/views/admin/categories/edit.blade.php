@extends('admin.layouts.main')

@section('title', 'Edit Category')

@section('content')
<h2 class="mb-4">Edit Category</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ $category->description }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Image</label>
                @if($category->image)
                <div class="mb-2">
                    <img src="{{ $category->image ? asset('storage/' . $category->image) : $category->image }}" width="100" class="img-thumbnail">
                </div>
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Or enter image URL</small>
                <input type="text" name="image_url" class="form-control mt-2" placeholder="https://example.com/image.jpg" value="{{ $category->image }}">
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_featured" class="form-check-input" id="featured" {{ $category->is_featured ? 'checked' : '' }}>
                    <label class="form-check-label" for="featured">Featured Category</label>
                </div>
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" id="active" {{ $category->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="active">Active</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Category</button>
            <a href="{{ route('admin.categories') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection