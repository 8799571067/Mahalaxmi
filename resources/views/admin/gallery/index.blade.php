@extends('layouts.admin')
@section('title','Gallery Manager')

@push('styles')
<style>
.gal-adm-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1.2rem}
.ga-card{background:var(--card);border:1px solid rgba(255,255,255,.06);border-radius:8px;overflow:hidden;position:relative;transition:border-color .2s}
.ga-card:hover{border-color:rgba(249,115,22,.3)}
.ga-img{width:100%;aspect-ratio:4/3;background:linear-gradient(135deg,#1e2535,#252d40);display:flex;align-items:center;justify-content:center;font-size:2.5rem;overflow:hidden;position:relative}
.ga-img img{width:100%;height:100%;object-fit:cover;position:absolute;inset:0}
.ga-info{padding:.9rem}
.ga-info h5{font-family:'Barlow Condensed',sans-serif;font-size:.92rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ga-info .gi-cat{font-size:.72rem;color:var(--orange);font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:1px}
.ga-info .gi-loc{font-size:.75rem;color:var(--muted);margin-top:3px}
.ga-info .gi-inactive{display:inline-block;font-size:.68rem;background:rgba(239,68,68,.1);border:1px solid var(--red);color:var(--red);padding:2px 7px;border-radius:2px;font-family:'Barlow Condensed',sans-serif;letter-spacing:1px;text-transform:uppercase;margin-top:4px}
.ga-actions{position:absolute;top:8px;right:8px;display:flex;gap:5px;opacity:0;transition:opacity .2s}
.ga-card:hover .ga-actions{opacity:1}
.ga-act{width:30px;height:30px;border-radius:4px;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.9rem;transition:all .2s}
.ga-edit{background:rgba(59,130,246,.2);color:var(--blue)}
.ga-edit:hover{background:var(--blue);color:#fff}
.ga-rm{background:rgba(239,68,68,.2);color:var(--red)}
.ga-rm:hover{background:var(--red);color:#fff}
</style>
@endpush

@section('admin-content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem">
  <h1 style="margin-bottom:0">Gallery Manager <span style="font-size:1rem;color:var(--muted);font-family:'Barlow',sans-serif">{{ $images->count() }} photos</span></h1>
  <a href="{{ route('admin.gallery.create') }}" class="sbtn-sm">+ Add Photo</a>
</div>

@if($images->count())
<div class="gal-adm-grid">
  @foreach($images as $img)
  <div class="ga-card">
    <div class="ga-img">
      @if($img->image_path)<img src="{{ $img->image_url }}" alt="{{ $img->title }}" loading="lazy"/>@else🔩@endif
    </div>
    <div class="ga-actions">
      <a href="{{ route('admin.gallery.edit', $img->id) }}" class="ga-act ga-edit" title="Edit">✏</a>
      <form method="POST" action="{{ route('admin.gallery.destroy', $img->id) }}" onsubmit="return confirm('Delete this photo?')" style="display:inline">
        @csrf @method('DELETE')
        <button type="submit" class="ga-act ga-rm" title="Delete">✕</button>
      </form>
    </div>
    <div class="ga-info">
      <h5>{{ $img->title }}</h5>
      <div class="gi-cat">{{ \App\Models\GalleryImage::categories()[$img->category] ?? $img->category }}</div>
      @if($img->location)<div class="gi-loc">📍 {{ $img->location }}</div>@endif
      @if(!$img->is_active)<div class="gi-inactive">Hidden</div>@endif
    </div>
  </div>
  @endforeach
</div>
@else
<div class="adm-card" style="text-align:center;padding:3rem">
  <div style="font-size:3rem;margin-bottom:1rem">🖼</div>
  <p style="color:var(--muted);margin-bottom:1.5rem">No photos yet. Add your first project photo!</p>
  <a href="{{ route('admin.gallery.create') }}" class="sbtn">+ Add First Photo</a>
</div>
@endif
@endsection
