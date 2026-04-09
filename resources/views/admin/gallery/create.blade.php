@extends('layouts.admin')
@section('title','Add Photo')

@section('admin-content')
<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem">
  <a href="{{ route('admin.gallery.index') }}" class="act act-view">← Back</a>
  <h1 style="margin-bottom:0">Add New Photo</h1>
</div>

<div class="adm-card" style="max-width:800px">
  @if($errors->any())
  <div style="background:rgba(239,68,68,.1);border:1px solid var(--red);color:var(--red);padding:10px 14px;border-radius:4px;margin-bottom:1.2rem;font-size:.88rem">
    @foreach($errors->all() as $e)<div>❌ {{ $e }}</div>@endforeach
  </div>
  @endif

  <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="fg">
      <label>Upload Image *</label>
      <div class="drop-zone" onclick="document.getElementById('imgFile').click()" id="dropZone">
        <div class="dz-icon" id="dzIcon">📤</div>
        <p id="dzText">Click to select an image (JPG, PNG, WebP — max 5MB)</p>
        <input type="file" id="imgFile" name="image" accept="image/*" style="display:none" onchange="previewImg(this)" required/>
      </div>
      <img id="previewImg" src="" alt="Preview" style="display:none;max-height:200px;margin-top:1rem;border-radius:6px;border:1px solid rgba(249,115,22,.2)"/>
    </div>

    <div class="fg-row">
      <div class="fg">
        <label>Project Title *</label>
        <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Industrial Steel Frame" required/>
      </div>
      <div class="fg">
        <label>Category *</label>
        <select name="category" required>
          <option value="">Select category...</option>
          @foreach($categories as $k => $v)
          <option value="{{ $k }}" {{ old('category') == $k ? 'selected' : '' }}>{{ $v }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="fg-row">
      <div class="fg">
        <label>Location</label>
        <input type="text" name="location" value="{{ old('location') }}" placeholder="e.g. Naroda, Ahmedabad"/>
      </div>
      <div class="fg">
        <label>Sort Order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" placeholder="0"/>
      </div>
    </div>

    <div class="fg">
      <label>Description</label>
      <textarea name="description" placeholder="Brief description of the project...">{{ old('description') }}</textarea>
    </div>

    <div class="fg">
      <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }} style="width:auto;accent-color:var(--orange)"/>
        <span>Visible on website (Active)</span>
      </label>
    </div>

    <div style="display:flex;gap:.75rem;flex-wrap:wrap">
      <button type="submit" class="sbtn">💾 Save Photo</button>
      <a href="{{ route('admin.gallery.index') }}" class="sbtn" style="background:rgba(255,255,255,.07);color:var(--muted);border:1px solid rgba(255,255,255,.1)">Cancel</a>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
function previewImg(input){
  if(input.files && input.files[0]){
    const reader = new FileReader();
    reader.onload = e => {
      const p = document.getElementById('previewImg');
      p.src = e.target.result;
      p.style.display = 'block';
      document.getElementById('dzText').textContent = input.files[0].name;
      document.getElementById('dzIcon').textContent = '✅';
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
@endpush
