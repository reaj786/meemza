@extends('admin.layouts.main')

@section('title', 'Message Details')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.contacts') }}" class="btn btn-secondary">&larr; Back to Messages</a>
</div>

<div class="card">
    <div class="card-header">
        <h4>Message from {{ $message->name }}</h4>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <p><strong>Name:</strong> {{ $message->name }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Phone:</strong> {{ $message->phone }}</p>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <p><strong>Email:</strong> {{ $message->email ?? 'N/A' }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Date:</strong> {{ $message->created_at->format('d M Y, h:i A') }}</p>
            </div>
        </div>
        <hr>
        <h5>Message:</h5>
        <p style="white-space: pre-wrap;">{{ $message->message }}</p>
    </div>
</div>
@endsection