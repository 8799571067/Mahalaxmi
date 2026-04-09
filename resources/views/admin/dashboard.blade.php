@extends('layouts.admin')
@section('title','Dashboard')

@push('styles')
<style>
.stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1.2rem;margin-bottom:2rem}
.stat-card{background:var(--card);border:1px solid rgba(255,255,255,.06);border-radius:8px;padding:1.5rem;position:relative;overflow:hidden}
.stat-card::after{content:'';position:absolute;bottom:0;left:0;right:0;height:3px}
.stat-card:nth-child(1)::after{background:var(--orange)}
.stat-card:nth-child(2)::after{background:var(--green)}
.stat-card:nth-child(3)::after{background:var(--blue)}
.stat-card:nth-child(4)::after{background:var(--amber)}
.stat-card .icon{font-size:1.6rem;margin-bottom:.8rem}
.stat-card .val{font-family:'Bebas Neue',sans-serif;font-size:2.5rem;color:#fff;line-height:1}
.stat-card .lbl{font-size:.75rem;color:var(--muted);letter-spacing:1px;text-transform:uppercase;margin-top:4px;font-family:'Barlow Condensed',sans-serif}
@media(max-width:768px){.stat-grid{grid-template-columns:1fr 1fr}}
</style>
@endpush

@section('admin-content')
<h1>Dashboard</h1>

<div class="stat-grid">
  <div class="stat-card"><div class="icon">📥</div><div class="val">{{ $totalInquiries }}</div><div class="lbl">Total Inquiries</div></div>
  <div class="stat-card"><div class="icon">🆕</div><div class="val">{{ $newInquiries }}</div><div class="lbl">New Inquiries</div></div>
  <div class="stat-card"><div class="icon">🖼</div><div class="val">{{ $totalPhotos }}</div><div class="lbl">Gallery Photos</div></div>
  <div class="stat-card"><div class="icon">✅</div><div class="val">{{ $totalInquiries - $newInquiries }}</div><div class="lbl">Replied</div></div>
</div>

<div class="adm-card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.2rem">
    <h2 style="font-family:'Barlow Condensed',sans-serif;font-size:1.1rem;font-weight:700;text-transform:uppercase;letter-spacing:2px;color:#fff">Recent Inquiries</h2>
    <a href="{{ route('admin.inquiries.index') }}" class="sbtn-sm">View All →</a>
  </div>
  @if($recentInquiries->count())
  <table class="adm-table">
    <thead><tr><th>Name</th><th>Phone</th><th>Service</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      @foreach($recentInquiries as $inq)
      <tr>
        <td>{{ $inq->name }}</td>
        <td>{{ $inq->phone }}</td>
        <td>{{ $inq->service ?? '—' }}</td>
        <td>{{ $inq->created_at->format('d M Y') }}</td>
        <td><span class="{{ $inq->is_read ? 'badge-read' : 'badge-new' }}">{{ $inq->is_read ? 'Read' : 'New' }}</span></td>
        <td><a href="{{ route('admin.inquiries.show', $inq->id) }}" class="act act-view">View</a></td>
      </tr>
      @endforeach
    </tbody>
  </table>
  @else
  <p style="color:var(--muted)">No inquiries yet.</p>
  @endif
</div>
@endsection
