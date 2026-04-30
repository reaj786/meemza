@extends('admin.layouts.main')

@section('title', 'Edit Product')

@section('content')
<h2 class="mb-4">Edit Product</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Short Description</label>
                <textarea name="short_description" class="form-control" rows="2">{{ $product->short_description }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="5">{{ $product->description }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" name="price" class="form-control" step="0.01" value="{{ $product->price }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Discount Price</label>
                        <input type="number" name="discount_price" class="form-control" step="0.01" value="{{ $product->discount_price }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Stock Quantity</label>
                        <input type="number" name="stock_quantity" class="form-control" value="{{ $product->stock_quantity }}" required>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Product Image</label>
                @if($product->image)
                <div class="mb-2">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : $product->image }}" width="100" class="img-thumbnail">
                </div>
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Or enter image URL below</small>
                <input type="text" name="image_url" class="form-control mt-2" placeholder="https://example.com/image.jpg" value="{{ $product->image }}">
            </div>
            <div class="row mb-3">
                <div class="col-md-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_featured" class="form-check-input" id="featured" {{ $product->is_featured ? 'checked' : '' }}>
                        <label class="form-check-label" for="featured">Featured</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_flash_sale" class="form-check-input" id="flash" {{ $product->is_flash_sale ? 'checked' : '' }}>
                        <label class="form-check-label" for="flash">Flash Sale</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_free_delivery" class="form-check-input" id="delivery" {{ $product->is_free_delivery ? 'checked' : '' }}>
                        <label class="form-check-label" for="delivery">Free Delivery</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" id="active" {{ $product->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="active">Active</label>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Product</button>
            <a href="{{ route('admin.products') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection