@extends('layouts.admin')

@section('title', 'Inquiries | Luxe Estates Admin')
@section('page_title', 'Inquiries')
@section('page_subtitle', 'Review and update incoming property and contact leads.')

@section('content')
    <div class="admin-card">
        <div class="admin-toolbar">
            <form method="GET" action="{{ route('admin.inquiries.index') }}" style="display: flex; gap: 12px; align-items: center;">
                <select name="status" class="admin-select">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $item)
                        <option value="{{ $item }}" @selected($status === $item)>{{ ucfirst($item) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="admin-btn-secondary">Filter</button>
            </form>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Lead</th>
                    <th>Inquiry</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inquiries as $inquiry)
                    <tr>
                        <td>
                            <strong>{{ $inquiry->first_name }} {{ $inquiry->last_name }}</strong>
                            <div class="admin-muted">{{ $inquiry->email }}</div>
                            @if ($inquiry->phone)
                                <div class="admin-muted">{{ $inquiry->phone }}</div>
                            @endif
                        </td>
                        <td>
                            <div>{{ $inquiry->subject }}</div>
                            <div class="admin-muted">{{ $inquiry->inquiry_type }}</div>
                            @if ($inquiry->property)
                                <div class="admin-muted">Property: {{ $inquiry->property->title }}</div>
                            @endif
                        </td>
                        <td><span class="badge {{ $inquiry->status }}">{{ ucfirst($inquiry->status) }}</span></td>
                        <td>{{ optional($inquiry->submitted_at)->format('M j, Y g:i A') }}</td>
                        <td><a href="{{ route('admin.inquiries.edit', $inquiry) }}" class="admin-btn-secondary">Manage</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-muted">No inquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">{{ $inquiries->onEachSide(1)->links('admin.partials.pagination') }}</div>
    </div>
@endsection
