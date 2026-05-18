@extends('layouts.admin')

@section('title', 'Edit Property | Luxe Estates Admin')
@section('page_title', 'Edit Property')
@section('page_subtitle', 'Update content, publishing state, and image gallery.')

@section('page_actions')
    <a href="{{ route('properties.show', $property) }}" class="admin-btn-secondary" target="_blank" rel="noopener">View Listing</a>
@endsection

@section('content')
    <form method="POST" action="{{ route('admin.properties.update', $property) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.properties._form', ['submitLabel' => 'Save Changes'])
    </form>

    <div class="admin-card" style="margin-top: 20px;">
        <div class="admin-toolbar">
            <h2 style="margin: 0;">Property Images</h2>
            <div class="admin-muted">{{ $property->images->count() }} uploaded</div>
        </div>

        <div class="thumb-grid">
            @forelse ($property->images as $image)
                <div class="thumb-card">
                    <img src="{{ $image->url }}" alt="{{ $image->alt_text ?: $property->title }}">
                    <div class="thumb-card-body">
                        <div style="display: flex; justify-content: space-between; gap: 8px; margin-bottom: 12px;">
                            <span class="badge {{ $image->is_primary ? 'published' : 'draft' }}">{{ $image->is_primary ? 'Primary' : 'Gallery' }}</span>
                        </div>
                        <div class="admin-actions">
                            @unless ($image->is_primary)
                                <form method="POST" action="{{ route('admin.properties.images.primary', [$property, $image]) }}">
                                    @csrf
                                    <button type="submit" class="admin-btn-secondary">Make Primary</button>
                                </form>
                            @endunless
                            <form method="POST" action="{{ route('admin.properties.images.destroy', [$property, $image]) }}" onsubmit="return confirm('Remove this image?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="admin-muted">No images uploaded yet.</div>
            @endforelse
        </div>
    </div>
@endsection
