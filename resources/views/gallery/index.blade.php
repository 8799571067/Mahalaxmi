@extends('layouts.app')
@section('title','Gallery')
@section('meta_desc','Browse completed welding, fabrication and colour coating projects by Mahalaxmi Fabrication across Gujarat.')

@push('styles')
<style>
.gal-hero{background:linear-gradient(135deg,#1a1f2e,#0d1117);padding:3.5rem 5%;text-align:center;border-bottom:1px solid rgba(249,115,22,.15)}
.gal-filters{display:flex;gap:.75rem;justify-content:center;flex-wrap:wrap;margin-top:2rem}
.gf{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);color:var(--muted);padding:8px 20px;font-family:'Barlow Condensed',sans-serif;font-size:.85rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;border-radius:3px;cursor:pointer;transition:all .2s;text-decoration:none;display:inline-block}
.gf:hover,.gf.active{background:var(--orange);border-color:var(--orange);color:#fff}

.gal-section{padding:3rem 5%}
.gal-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.2rem;max-width:1200px;margin:0 auto}
.gal-item{background:var(--card);border-radius:6px;overflow:hidden;border:1px solid rgba(255,255,255,.06);cursor:pointer;transition:transform .3s,box-shadow .3s;position:relative}
.gal-item:nth-child(4n+1){grid-column:span 2}
.gal-item:hover{transform:scale(1.02);box-shadow:0 20px 40px rgba(0,0,0,.5)}
.gal-thumb{width:100%;aspect-ratio:16/9;overflow:hidden;position:relative;background:linear-gradient(135deg,#1e2535,#252d40);display:flex;align-items:center;justify-content:center;font-size:4rem}
.gal-thumb img{width:100%;height:100%;object-fit:cover;transition:transform .4s ease;position:absolute;inset:0}
.gal-item:hover .gal-thumb img{transform:scale(1.07)}
.gal-overlay{position:absolute;inset:0;background:rgba(249,115,22,.9);display:flex;flex-direction:column;align-items:center;justify-content:center;opacity:0;transition:opacity .3s;padding:1rem}
.gal-item:hover .gal-overlay{opacity:1}
.gal-overlay h4{font-family:'Bebas Neue',sans-serif;font-size:1.5rem;letter-spacing:2px;color:#fff;text-align:center}
.gal-overlay p{font-size:.85rem;color:rgba(255,255,255,.9);margin-top:4px;text-align:center}
.gal-overlay .ov-loc{font-size:.75rem;color:rgba(255,255,255,.75);margin-top:6px;display:flex;align-items:center;gap:4px;font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:1px}
.gal-info{padding:1rem 1.2rem}
.gal-info h4{font-family:'Barlow Condensed',sans-serif;font-size:.95rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#fff}
.gal-info p{font-size:.78rem;color:var(--muted);margin-top:3px}
.gal-info .gi-loc{display:inline-flex;align-items:center;gap:4px;font-size:.72rem;color:var(--orange);margin-top:5px;font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:1px}

.empty-state{text-align:center;padding:5rem 1rem;color:var(--muted)}
.empty-state .icon{font-size:4rem;margin-bottom:1rem}
.empty-state h3{font-family:'Barlow Condensed',sans-serif;font-size:1.5rem;text-transform:uppercase;letter-spacing:1px;color:#fff}

/* lightbox */
.lb{display:none;position:fixed;inset:0;background:rgba(0,0,0,.9);z-index:999;align-items:center;justify-content:center;padding:2rem}
.lb.open{display:flex}
.lb-content{max-width:900px;width:100%;background:var(--card);border-radius:8px;overflow:hidden;border:1px solid rgba(249,115,22,.3);position:relative}
.lb-img{width:100%;aspect-ratio:16/9;object-fit:cover;background:#0d1117;display:flex;align-items:center;justify-content:center;font-size:8rem}
.lb-info{padding:1.2rem 1.5rem}
.lb-info h3{font-family:'Bebas Neue',sans-serif;font-size:1.5rem;letter-spacing:2px;color:#fff}
.lb-info p{color:var(--muted);font-size:.9rem;margin-top:.4rem;line-height:1.6}
.lb-info .lb-loc{font-size:.8rem;color:var(--orange);margin-top:.5rem;font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:1px}
.lb-close{position:absolute;top:12px;right:12px;width:36px;height:36px;background:rgba(0,0,0,.6);border-radius:50%;border:1px solid rgba(255,255,255,.2);color:#fff;font-size:1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s}
.lb-close:hover{background:var(--orange)}

@media(max-width:768px){
  .gal-grid{grid-template-columns:1fr 1fr}
  .gal-item:nth-child(4n+1){grid-column:span 2}
}
@media(max-width:480px){
  .gal-grid{grid-template-columns:1fr}
  .gal-item:nth-child(4n+1){grid-column:span 1}
}
</style>
@endpush

@section('content')

<div class="gal-hero">
  <div class="sec-tag fade-up">Our Work</div>
  <div class="sec-title fade-up">Project <span>Gallery</span></div>
  <p class="sec-sub fade-up">Browse completed projects across Gujarat — click any photo to view details</p>

  <div class="gal-filters fade-up">
    <a href="{{ route('gallery') }}" class="{{ $category === 'all' ? 'gf active' : 'gf' }}">All Projects</a>
    @foreach($categories as $key => $label)
    <a href="{{ route('gallery', ['category' => $key]) }}" class="{{ $category === $key ? 'gf active' : 'gf' }}">{{ $label }}</a>
    @endforeach
  </div>
</div>

<div class="gal-section">
  @if($images->count())
  <div class="gal-grid">
    @foreach($images as $img)
    <div class="gal-item fade-up" onclick="openLightbox('{{ $img->image_url }}','{{ addslashes($img->title) }}','{{ addslashes($img->description ?? '') }}','{{ addslashes($img->location ?? '') }}','{{ $categories[$img->category] ?? $img->category }}')">
      <div class="gal-thumb">
        @if($img->image_path)
          <img src="{{ $img->image_url }}" alt="{{ $img->title }}" loading="lazy"/>
        @else
          🔩
        @endif
        <div class="gal-overlay">
          <h4>{{ $img->title }}</h4>
          <p>{{ $categories[$img->category] ?? $img->category }}</p>
          @if($img->location)
          <div class="ov-loc">📍 {{ $img->location }}</div>
          @endif
        </div>
      </div>
      <div class="gal-info">
        <h4>{{ $img->title }}</h4>
        <p>{{ $categories[$img->category] ?? $img->category }} · {{ $img->created_at->format('Y') }}</p>
        @if($img->location)
        <div class="gi-loc">📍 {{ $img->location }}</div>
        @endif
      </div>
    </div>
    @endforeach
  </div>
  @else
  <div class="empty-state">
    <div class="icon">🔩</div>
    <h3>No photos yet</h3>
    <p>Photos will appear here once added from the Admin Panel.</p>
  </div>
  @endif
</div>

{{-- LIGHTBOX --}}
<div class="lb" id="lb" onclick="if(event.target===this)closeLightbox()">
  <div class="lb-content">
    <div class="lb-img" id="lbImg"></div>
    <div class="lb-info">
      <h3 id="lbTitle"></h3>
      <p id="lbDesc"></p>
      <div class="lb-loc" id="lbLoc"></div>
    </div>
    <button class="lb-close" onclick="closeLightbox()">✕</button>
  </div>
</div>

<div class="cta-strip fade-up">
  <div>
    <h2>Like What You See?</h2>
    <p>Let us build something great for your project too.</p>
  </div>
  <a href="{{ route('contact') }}" class="btn-white">📞 Get a Free Quote</a>
</div>

<footer>
  <div class="ft-logo">Mahalaxmi <span>Fabrication</span></div>
  <p>© {{ date('Y') }} Mahalaxmi Fabrication. All rights reserved.</p>
  <p>Ahmedabad, Gujarat, India</p>
</footer>

@endsection

@push('scripts')
<script>
function openLightbox(imgUrl, title, desc, loc, cat){
  const lb = document.getElementById('lb');
  const lbImg = document.getElementById('lbImg');
  lbImg.innerHTML = imgUrl ? `<img src="${imgUrl}" alt="${title}" style="width:100%;height:100%;object-fit:cover">` : '🔩';
  document.getElementById('lbTitle').textContent = title;
  document.getElementById('lbDesc').textContent = desc || cat;
  document.getElementById('lbLoc').textContent = loc ? '📍 ' + loc : '';
  lb.classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeLightbox(){
  document.getElementById('lb').classList.remove('open');
  document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if(e.key === 'Escape') closeLightbox(); });
</script>
@endpush
