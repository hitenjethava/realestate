@extends('layouts.admin')

@section('title', 'Manage Inquiry | Luxe Estates Admin')
@section('page_title', 'Manage Inquiry')
@section('page_subtitle', 'Review the lead details and update follow-up status.')

@section('page_actions')
    <a href="{{ route('admin.inquiries.index') }}" class="admin-btn-secondary">Back to Inquiries</a>
@endsection

@section('content')
    <div class="admin-grid admin-two-col">
        <div class="admin-card">
            <h2 style="margin-top: 0;">Lead Details</h2>
            <div class="admin-grid">
                <div><strong>Name:</strong> {{ $inquiry->first_name }} {{ $inquiry->last_name }}</div>
                <div><strong>Email:</strong> {{ $inquiry->email }}</div>
                <div><strong>Phone:</strong> {{ $inquiry->phone ?: 'Not provided' }}</div>
                <div><strong>Type:</strong> {{ $inquiry->inquiry_type }}</div>
                <div><strong>Subject:</strong> {{ $inquiry->subject }}</div>
                <div><strong>Submitted:</strong> {{ optional($inquiry->submitted_at)->format('M j, Y g:i A') }}</div>
                @if ($inquiry->property)
                    <div><strong>Related Property:</strong> {{ $inquiry->property->title }}</div>
                @endif
                <div class="admin-card" style="box-shadow: none;">
                    <strong>Message</strong>
                    <p style="margin: 10px 0 0; line-height: 1.7;">{{ $inquiry->message }}</p>
                </div>
            </div>
        </div>

        <div class="admin-card">
            <h2 style="margin-top: 0;">Update Status</h2>
            <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}" class="admin-grid">
                @csrf
                @method('PUT')
                <div class="admin-field">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="admin-select">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $inquiry->status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="admin-field">
                    <label for="admin_notes">Admin Notes</label>
                    <textarea id="admin_notes" name="admin_notes" class="admin-textarea" placeholder="Follow-up notes, next steps, call outcomes...">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
                </div>

                <button type="submit" class="admin-btn">Save Inquiry</button>
            </form>
        </div>
    </div>
@endsection
