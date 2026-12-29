@extends('layouts.admin')

@php($title = $message->subject)

@section('admin-content')

<a href="{{ route('admin.messages') }}" class="back-link">→ العودة إلى الرسائل</a>

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

<div class="panel" data-reveal style="margin-bottom:24px;">
    <div class="panel-head">
        <div>
            <h2 style="margin:0 0 4px;">{{ $message->subject }}</h2>
            <p class="muted">{{ $message->name }} · {{ $message->email }} @if($message->phone) · {{ $message->phone }} @endif</p>
        </div>
        <span class="badge-status {{ ['new' => 'upcoming', 'read' => 'pending', 'replied' => 'graded'][$message->status] }}">
            {{ ['new' => 'جديدة', 'read' => 'مقروءة', 'replied' => 'تم الرد'][$message->status] }}
        </span>
    </div>
    <p style="margin:16px 0 0; line-height:1.8;">{{ $message->message }}</p>
    <p class="muted small" style="margin-top:16px;">وصلت بتاريخ {{ $message->created_at->translatedFormat('j F Y، h:i A') }}</p>
</div>

<div class="panel" data-reveal style="max-width:640px;">
    <h3 style="margin-top:0;">الرد على الرسالة</h3>
    <p class="muted small" style="margin-bottom:16px;">سيتم إرسال ردك مباشرة إلى بريد {{ $message->email }}.</p>
    <form method="POST" action="{{ route('admin.messages.reply', $message) }}" class="auth-form">
        @csrf
        <textarea name="reply" rows="6" placeholder="اكتب ردك هنا..." required>{{ old('reply') }}</textarea>
        <button type="submit" class="btn btn-primary btn-lg">إرسال الرد</button>
    </form>

    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('حذف هذه الرسالة؟');" style="margin-top:16px;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline" style="color:#ef4444;border-color:#ef4444;">حذف الرسالة</button>
    </form>
</div>

@endsection