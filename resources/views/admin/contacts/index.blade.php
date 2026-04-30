@extends('admin.layouts.main')

@section('title', 'Contact Messages')

@section('content')
<h2 class="mb-4">Contact Messages</h2>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $message)
                <tr>
                    <td>{{ $message->id }}</td>
                    <td>{{ $message->name }}</td>
                    <td>{{ $message->phone }}</td>
                    <td>{{ Str::limit($message->message, 50) }}</td>
                    <td>
                        <span class="badge bg-{{ $message->is_read ? 'success' : 'warning' }}">
                            {{ $message->is_read ? 'Read' : 'Unread' }}
                        </span>
                    </td>
                    <td>{{ $message->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.contacts.show', $message->id) }}" class="btn btn-sm btn-info">View</a>
                        <form action="{{ route('admin.contacts.destroy', $message->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">No messages found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $messages->links() }}
    </div>
</div>
@endsection