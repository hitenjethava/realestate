@extends('layouts.admin')

@section('title', 'Dashboard | Luxe Estates Admin')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'A quick view of inventory, taxonomy, and incoming leads.')

@section('page_actions')
    <a href="{{ route('admin.properties.create') }}" class="admin-btn">Add Property</a>
@endsection

@section('content')
    <div class="admin-grid admin-stats">
        <div class="admin-card"><div class="stat-label">Total Properties</div><div class="stat-value">{{ $stats['properties'] }}</div><div class="admin-muted">{{ $stats['published_properties'] }} published</div></div>
        <div class="admin-card"><div class="stat-label">Featured Properties</div><div class="stat-value">{{ $stats['featured_properties'] }}</div><div class="admin-muted">Shown on the homepage</div></div>
        <div class="admin-card"><div class="stat-label">Total Inquiries</div><div class="stat-value">{{ $stats['inquiries'] }}</div><div class="admin-muted">{{ $stats['new_inquiries'] }} new leads</div></div>
        <div class="admin-card"><div class="stat-label">Property Types</div><div class="stat-value">{{ $stats['types'] }}</div><div class="admin-muted">Active listing types available</div></div>
    </div>

    <div class="admin-grid admin-two-col" style="margin-top: 20px;">
        <div class="admin-card">
            <div class="admin-toolbar">
                <h2 style="margin: 0;">Recent Properties</h2>
                <a href="{{ route('admin.properties.index') }}" class="admin-btn-secondary">Manage</a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Property</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentProperties as $property)
                        <tr>
                            <td>
                                <strong>{{ $property->title }}</strong>
                                <div class="admin-muted">{{ $property->location }}</div>
                            </td>
                            <td>{{ $property->type->name }}</td>
                            <td>
                                <span class="badge {{ $property->is_published ? 'published' : 'draft' }}">
                                    {{ $property->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td>{{ $property->formatted_price }}{{ $property->price_suffix }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="admin-muted">No properties yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-card">
            <div class="admin-toolbar">
                <h2 style="margin: 0;">Recent Inquiries</h2>
                <a href="{{ route('admin.inquiries.index') }}" class="admin-btn-secondary">View All</a>
            </div>
            <div class="admin-grid">
                @forelse ($recentInquiries as $inquiry)
                    <a href="{{ route('admin.inquiries.edit', $inquiry) }}" class="admin-card" style="padding: 16px; box-shadow: none;">
                        <div style="display: flex; justify-content: space-between; gap: 12px;">
                            <strong>{{ $inquiry->first_name }} {{ $inquiry->last_name }}</strong>
                            <span class="badge {{ $inquiry->status }}">{{ ucfirst($inquiry->status) }}</span>
                        </div>
                        <div class="admin-muted" style="margin-top: 6px;">{{ $inquiry->email }}</div>
                        <div style="margin-top: 6px;">{{ $inquiry->subject }}</div>
                        @if ($inquiry->property)
                            <div class="admin-muted" style="margin-top: 6px;">For {{ $inquiry->property->title }}</div>
                        @endif
                    </a>
                @empty
                    <div class="admin-muted">No inquiries yet.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
