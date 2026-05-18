@extends('layouts.admin')

@section('title', 'Types | Luxe Estates Admin')
@section('page_title', 'Property Types')
@section('page_subtitle', 'Manage listing types like villa, apartment, and commercial.')

@section('content')
    <div class="admin-grid admin-two-col">
        <div class="admin-card">
            <h2 style="margin-top: 0;">{{ $type->exists ? 'Edit Type' : 'Add Type' }}</h2>
            <form method="POST" action="{{ $type->exists ? route('admin.types.update', $type) : route('admin.types.store') }}">
                @csrf
                @if ($type->exists)
                    @method('PUT')
                @endif
                <div class="admin-grid">
                    <div class="admin-field">
                        <label for="name">Name</label>
                        <input id="name" type="text" name="name" class="admin-input" value="{{ old('name', $type->name) }}" required>
                    </div>
                    <div class="admin-field">
                        <label for="slug">Slug</label>
                        <input id="slug" type="text" name="slug" class="admin-input" value="{{ old('slug', $type->slug) }}">
                    </div>
                    <div class="admin-field">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" class="admin-textarea">{{ old('description', $type->description) }}</textarea>
                    </div>
                    <label style="display: flex; align-items: center; gap: 10px;">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $type->exists ? $type->is_active : true))>
                        Active
                    </label>
                    <div style="display: flex; gap: 12px;">
                        <button type="submit" class="admin-btn">{{ $type->exists ? 'Save Type' : 'Create Type' }}</button>
                        @if ($type->exists)
                            <a href="{{ route('admin.types.index') }}" class="admin-btn-secondary">Reset</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="admin-card">
            <h2 style="margin-top: 0;">Existing Types</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Properties</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($types as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->name }}</strong>
                                <div class="admin-muted">{{ $item->slug }}</div>
                            </td>
                            <td>{{ $item->properties_count }}</td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('admin.types.edit', $item) }}" class="admin-btn-secondary">Edit</a>
                                    <form method="POST" action="{{ route('admin.types.destroy', $item) }}" onsubmit="return confirm('Delete this type?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="admin-muted">No types yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
