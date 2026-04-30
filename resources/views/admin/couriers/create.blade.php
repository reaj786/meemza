@extends('admin.layouts.main')

@section('title', 'Add Courier')

@section('content')
<h2 class="mb-4">Add New Courier</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.couriers.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Courier Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Courier Charge (৳)</label>
                        <input type="number" name="charge" class="form-control" step="0.01" required>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">City Available</label>
                <textarea name="cities_available" class="form-control" rows="2" placeholder="e.g. Dhaka, Chattogram, Sylhet"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Zone Available</label>
                <textarea name="zones_available" class="form-control" rows="2" placeholder="e.g. Zone 1, Zone 2, Zone 3"></textarea>
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" id="active" checked>
                    <label class="form-check-label" for="active">Active</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save Courier</button>
            <a href="{{ route('admin.couriers') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection