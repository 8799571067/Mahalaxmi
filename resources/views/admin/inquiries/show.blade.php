@extends('layouts.admin')
@section('title','Inquiry #' . $inquiry->id)

@section('admin-content')
<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem">
  <a href="{{ route('admin.inquiries.index') }}" class="act act-view">← Back</a>
  <h1 style="margin-bottom:0">Inquiry #{{ $inquiry->id }}</h1>
  <span class="{{ $inquiry->is_read ? 'badge-read' : 'badge-new' }}">{{ $inquiry->is_read ? 'Read' : 'New' }}</span>
</div>

<div class="adm-card">
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">
    <div>
      <div class="fg"><label>Full Name</label><p style="color:#fff;font-size:1rem">{{ $inquiry->name }}</p></div>
      <div class="fg"><label>Phone</label><p style="color:#fff"><a href="tel:{{ $inquiry->phone }}" style="color:var(--orange)">{{ $inquiry->phone }}</a></p></div>
      <div class="fg"><label>Email</label><p style="color:#fff">{{ $inquiry->email ?? '—' }}</p></div>
    </div>
    <div>
      <div class="fg"><label>Service Required</label><p style="color:#fff">{{ $inquiry->service ?? '—' }}</p></div>
      <div class="fg"><label>Project Location</label><p style="color:#fff">{{ $inquiry->location ?? '—' }}</p></div>
      <div class="fg"><label>Budget Range</label><p style="color:#fff">{{ $inquiry->budget ?? '—' }}</p></div>
    </div>
  </div>
  <div class="fg">
    <label>Message</label>
    <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1);border-radius:4px;padding:1rem;color:var(--light);font-size:.95rem;line-height:1.7;min-height:80px">
      {{ $inquiry->message ?? 'No message provided.' }}
    </div>
  </div>
  <div class="fg"><label>Received On</label><p style="color:var(--muted)">{{ $inquiry->created_at->format('d M Y, h:i A') }}</p></div>

  <div style="display:flex;gap:.75rem;margin-top:1rem;flex-wrap:wrap">
    <a href="tel:{{ $inquiry->phone }}" class="sbtn">📞 Call Now</a>
    @if($inquiry->email)
    <a href="mailto:{{ $inquiry->email }}" class="sbtn" style="background:var(--blue)">📧 Send Email</a>
    @endif
    <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry->id) }}" onsubmit="return confirm('Delete this inquiry?')">
      @csrf @method('DELETE')
      <button type="submit" class="sbtn" style="background:var(--red)">🗑 Delete</button>
    </form>
  </div>
</div>
@endsection
