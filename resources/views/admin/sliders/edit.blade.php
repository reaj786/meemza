@extends('admin.layouts.main')

@section('title', 'Edit Slider')

@section('content')
<h2 class="mb-4">Edit Slider</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.sliders.update', $slider->id) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ $slider->title }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2">{{ $slider->description }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Image</label>
                @if($slider->image)
                <div class="mb-2">
                    <img src="{{ (strpos($slider->image, 'http') === 0) ? $slider->image : asset('storage/' . $slider->image) }}" width="200" class="img-thumbnail">
                </div>
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Or enter image URL below</small>
                <input type="text" name="image_url" class="form-control mt-2" placeholder="https://example.com/slider.jpg" value="{{ $slider->image }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Link URL</label>
                <input type="url" name="link" class="form-control" value="{{ $slider->link }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Order</label>
                <input type="number" name="order" class="form-control" value="{{ $slider->order }}">
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" id="active" {{ $slider->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="active">Active</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Slider</button>
            <a href="{{ route('admin.sliders') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection