@extends('layouts.admin')
@section('title','Inquiries')

@section('admin-content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
  <h1 style="margin-bottom:0">All Inquiries <span style="font-size:1rem;color:var(--orange);font-family:'Barlow',sans-serif;font-weight:500">{{ $newCount }} new</span></h1>
</div>

<div class="adm-card" style="padding:0;overflow:hidden">
  @if($inquiries->count())
  <div style="overflow-x:auto">
  <table class="adm-table">
    <thead>
      <tr>
        <th>#</th><th>Name</th><th>Phone</th><th>Email</th>
        <th>Service</th><th>Location</th><th>Date</th><th>Status</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
      @foreach($inquiries as $inq)
      <tr style="{{ !$inq->is_read ? 'background:rgba(249,115,22,.04)' : '' }}">
        <td>{{ $inq->id }}</td>
        <td><strong>{{ $inq->name }}</strong></td>
        <td><a href="tel:{{ $inq->phone }}" style="color:var(--orange);text-decoration:none">{{ $inq->phone }}</a></td>
        <td>{{ $inq->email ?? '—' }}</td>
        <td>{{ $inq->service ?? '—' }}</td>
        <td>{{ $inq->location ?? '—' }}</td>
        <td>{{ $inq->created_at->format('d M Y') }}</td>
        <td><span class="{{ $inq->is_read ? 'badge-read' : 'badge-new' }}">{{ $inq->is_read ? 'Read' : 'New' }}</span></td>
        <td>
          <div class="act-grp">
            <a href="{{ route('admin.inquiries.show', $inq->id) }}" class="act act-view">View</a>
            <form method="POST" action="{{ route('admin.inquiries.destroy', $inq->id) }}" onsubmit="return confirm('Delete this inquiry?')" style="display:inline">
              @csrf @method('DELETE')
              <button type="submit" class="act act-del">Delete</button>
            </form>
          </div>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  </div>
  <div style="padding:1rem 1.5rem">{{ $inquiries->links() }}</div>
  @else
  <div style="text-align:center;padding:3rem;color:var(--muted)">
    <div style="font-size:3rem;margin-bottom:1rem">📭</div>
    <p>No inquiries received yet. They will appear here after the contact form is submitted.</p>
  </div>
  @endif
</div>
@endsection
