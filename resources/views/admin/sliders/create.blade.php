@extends('admin.layouts.main')

@section('title', 'Add Slider')

@section('content')
<h2 class="mb-4">Add New Slider</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.sliders.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Or enter image URL below</small>
                <input type="text" name="image_url" class="form-control mt-2" placeholder="https://example.com/slider.jpg">
            </div>
            <div class="mb-3">
                <label class="form-label">Link URL</label>
                <input type="url" name="link" class="form-control" placeholder="https://">
            </div>
            <div class="mb-3">
                <label class="form-label">Order</label>
                <input type="number" name="order" class="form-control" value="0">
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" id="active" checked>
                    <label class="form-check-label" for="active">Active</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save Slider</button>
            <a href="{{ route('admin.sliders') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection