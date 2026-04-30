@extends('admin.layouts.main')

@section('title', 'Coupons')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Coupons</h2>
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">Add New Coupon</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Type</th>
                    <th>Value</th>
                    <th>Min Order</th>
                    <th>Valid Until</th>
                    <th>Usage</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                <tr>
                    <td><strong>{{ $coupon->code }}</strong></td>
                    <td>{{ ucfirst($coupon->type) }}</td>
                    <td>{{ $coupon->type == 'percentage' ? $coupon->value . '%' : '৳ ' . $coupon->value }}</td>
                    <td>{{ $coupon->min_order_amount ? '৳ ' . $coupon->min_order_amount : '-' }}</td>
                    <td>{{ $coupon->end_date ? $coupon->end_date : 'No limit' }}</td>
                    <td>{{ $coupon->used_count }}{{ $coupon->usage_limit ? '/' . $coupon->usage_limit : '' }}</td>
                    <td>
                        <span class="badge bg-{{ $coupon->is_active ? 'success' : 'danger' }}">
                            {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="table-action-btns">
                        <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center">No coupons found</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $coupons->links() }}
    </div>
</div>
@endsection