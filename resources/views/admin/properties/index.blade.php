@extends('layouts.admin')

@section('title', 'Properties | Luxe Estates Admin')
@section('page_title', 'Properties')
@section('page_subtitle', 'Create, update, publish, and remove listings.')

@section('page_actions')
    <a href="{{ route('admin.properties.create') }}" class="admin-btn">Add Property</a>
@endsection

@section('content')
    <div class="admin-card">
        <div class="admin-toolbar">
            <form method="GET" action="{{ route('admin.properties.index') }}" class="admin-search">
                <input type="text" name="search" class="admin-input" value="{{ $search }}" placeholder="Search title, location, or status">
            </form>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Listing</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Visibility</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($properties as $property)
                    <tr>
                        <td>
                            <strong>{{ $property->title }}</strong>
                            <div class="admin-muted">{{ $property->location }}</div>
                            <div class="admin-muted">{{ $property->status }}</div>
                        </td>
                        <td>{{ $property->type->name }}</td>
                        <td>{{ $property->formatted_price }}{{ $property->price_suffix }}</td>
                        <td>
                            <span class="badge {{ $property->is_published ? 'published' : 'draft' }}">{{ $property->is_published ? 'Published' : 'Draft' }}</span>
                            @if ($property->is_featured)
                                <span class="badge featured">Featured</span>
                            @endif
                        </td>
                        <td>
                            <div class="admin-actions">
                                <a href="{{ route('admin.properties.edit', $property) }}" class="admin-btn-secondary">Edit</a>
                                <a href="{{ route('properties.show', $property) }}" class="admin-btn-secondary" target="_blank" rel="noopener">View</a>
                                <form method="POST" action="{{ route('admin.properties.destroy', $property) }}" onsubmit="return confirm('Delete this property?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-muted">No properties found.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">{{ $properties->onEachSide(1)->links('admin.partials.pagination') }}</div>
    </div>
@endsection
