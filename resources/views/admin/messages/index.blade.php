@extends('layouts.admin')

@php($title = 'رسائل التواصل')

@section('admin-content')

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div class="tab-bar">
    <a href="{{ route('admin.messages') }}" class="{{ $status === 'all' ? 'active' : '' }}">الكل</a>
    <a href="{{ route('admin.messages', ['status' => 'new']) }}" class="{{ $status === 'new' ? 'active' : '' }}">جديدة</a>
    <a href="{{ route('admin.messages', ['status' => 'read']) }}" class="{{ $status === 'read' ? 'active' : '' }}">مقروءة</a>
    <a href="{{ route('admin.messages', ['status' => 'replied']) }}" class="{{ $status === 'replied' ? 'active' : '' }}">تم الرد</a>
</div>

<div data-reveal-group>
    @forelse ($messages as $message)
        <a href="{{ route('admin.messages.show', $message) }}" class="list-card" data-reveal style="text-decoration:none;">
            <div>
                <h4 style="margin:0 0 4px;">{{ $message->name }} — {{ $message->subject }}</h4>
                <p class="muted small" style="margin:0 0 6px;">{{ \Illuminate\Support\Str::limit($message->message, 100) }}</p>
                <div class="list-card-meta">
                    <span>{{ $message->email }}</span>
                    <span>{{ $message->created_at->diffForHumans() }}</span>
                </div>
            </div>
            <span class="badge-status {{ ['new' => 'upcoming', 'read' => 'pending', 'replied' => 'graded'][$message->status] }}">
                {{ ['new' => 'جديدة', 'read' => 'مقروءة', 'replied' => 'تم الرد'][$message->status] }}
            </span>
        </a>
    @empty
        <div class="empty-state">
            <span class="empty-state-icon">✉️</span>
            لا توجد رسائل.
        </div>
    @endforelse
</div>

{{ $messages->links() }}

@endsection