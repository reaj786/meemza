@extends('admin.layouts.main')

@section('title', 'Settings')

@section('content')
<h2 class="mb-4">Settings</h2>

<div class="card">
    <div class="card-body">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        <!-- <form method="POST" action="{{ route('admin.settings.update') }}"> -->
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Site Name</label>
                        <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? 'Meemza' }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="{{ $settings['phone'] ?? '01858000003' }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $settings['email'] ?? '' }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" value="{{ $settings['address'] ?? '' }}">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Site Logo</label>
                @if(!empty($settings['logo']))
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo" style="max-height: 80px;">
                    <br>
                    <a href="{{ route('admin.settings.deleteLogo') }}" class="text-danger" onclick="return confirm('Delete logo?')">Delete Logo</a>
                </div>
                @endif
                <input type="file" name="logo_file" class="form-control" accept="image/*">
                <small class="text-muted">Leave empty to keep current logo. Supported: jpg, png, gif, svg</small>
            </div>
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </form>
    </div>
</div>
@endsection