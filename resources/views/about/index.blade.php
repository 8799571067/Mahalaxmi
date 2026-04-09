@extends('layouts.app')
@section('title','About Us')
@section('meta_desc','Learn about Mahalaxmi Fabrication — 15+ years of expert welding and structural fabrication in Ahmedabad, Gujarat.')

@push('styles')
<style>
.about-hero{background:linear-gradient(135deg,#1a1f2e,#0d1117);padding:4rem 5% 0;border-bottom:1px solid rgba(249,115,22,.15)}
.ah-inner{display:grid;grid-template-columns:1fr 1fr;gap:5rem;max-width:1100px;margin:0 auto;align-items:end}
.ah-text{padding-bottom:4rem}
.ah-text h1{font-family:'Bebas Neue',sans-serif;font-size:clamp(2.5rem,5vw,4rem);letter-spacing:2px;color:#fff;margin-bottom:1rem}
.ah-text h1 span{color:var(--orange)}
.ah-text p{color:var(--muted);font-size:1.05rem;line-height:1.8;margin-bottom:.9rem}
.ah-img{background:var(--card);border-radius:8px 8px 0 0;border:1px solid rgba(249,115,22,.15);border-bottom:none;min-height:320px;display:flex;align-items:center;justify-content:center;font-size:8rem}

/* VIDEO */
.video-section{background:var(--steel);padding:4.5rem 5%}
.video-section .inner{max-width:900px;margin:0 auto}
.main-video{background:var(--card);border-radius:10px;overflow:hidden;border:1px solid rgba(249,115,22,.2);margin-top:2rem}
.video-thumb{width:100%;aspect-ratio:16/9;background:linear-gradient(135deg,#1a2535,#252d40);display:flex;align-items:center;justify-content:center;cursor:pointer;position:relative}
.play-btn{width:72px;height:72px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;box-shadow:0 0 0 12px rgba(249,115,22,.2),0 0 0 24px rgba(249,115,22,.08);transition:transform .2s;animation:pulse 2s ease-in-out infinite}
@keyframes pulse{0%,100%{box-shadow:0 0 0 12px rgba(249,115,22,.2),0 0 0 24px rgba(249,115,22,.08)}50%{box-shadow:0 0 0 16px rgba(249,115,22,.25),0 0 0 32px rgba(249,115,22,.1)}}
.play-btn:hover{transform:scale(1.1)}
.video-lbl{padding:1.1rem 1.5rem;font-family:'Barlow Condensed',sans-serif;font-size:.95rem;font-weight:600;text-transform:uppercase;letter-spacing:1px;color:var(--muted)}
.mini-videos{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-top:1.5rem}
.mini-vid{background:var(--card);border-radius:6px;overflow:hidden;border:1px solid rgba(255,255,255,.06);cursor:pointer;transition:border-color .2s}
.mini-vid:hover{border-color:rgba(249,115,22,.4)}
.mv-thumb{aspect-ratio:16/9;background:linear-gradient(135deg,#1e2535,#252d40);display:flex;align-items:center;justify-content:center;font-size:2rem;position:relative}
.mv-play{position:absolute;width:34px;height:34px;background:rgba(249,115,22,.85);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.7rem}
.mv-lbl{padding:.6rem .8rem;font-family:'Barlow Condensed',sans-serif;font-size:.78rem;text-transform:uppercase;letter-spacing:1px;color:var(--muted)}

/* TIMELINE */
.timeline-section{padding:5rem 5%;max-width:1100px;margin:0 auto}
.tl{position:relative;padding-left:3rem;margin-top:2.5rem}
.tl::before{content:'';position:absolute;left:14px;top:0;bottom:0;width:2px;background:linear-gradient(to bottom,var(--orange),transparent)}
.tl-item{position:relative;margin-bottom:2.5rem}
.tl-dot{position:absolute;left:-3rem;top:4px;width:28px;height:28px;background:var(--orange);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.78rem;font-weight:700;color:#fff;box-shadow:0 0 0 5px rgba(249,115,22,.2)}
.tl-item .yr{font-family:'Bebas Neue',sans-serif;font-size:1.1rem;color:var(--orange);letter-spacing:2px}
.tl-item h4{font-family:'Barlow Condensed',sans-serif;font-size:1.1rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#fff;margin-top:2px}
.tl-item p{color:var(--muted);font-size:.9rem;line-height:1.65;margin-top:.3rem}

/* TEAM */
.team-section{background:var(--steel);padding:4.5rem 5%}
.team-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.5rem;max-width:1100px;margin:2rem auto 0}
.tc{background:var(--card);border-radius:8px;overflow:hidden;border:1px solid rgba(255,255,255,.06);text-align:center;transition:transform .3s,border-color .3s}
.tc:hover{transform:translateY(-5px);border-color:rgba(249,115,22,.4)}
.tc-avatar{width:100%;aspect-ratio:1;background:linear-gradient(135deg,#1e2535,#252d40);display:flex;align-items:center;justify-content:center;font-size:3.5rem}
.tc-info{padding:1.2rem}
.tc-info h4{font-family:'Barlow Condensed',sans-serif;font-size:1.05rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#fff}
.tc-info p{font-size:.82rem;color:var(--orange);margin-top:4px}

/* CERTIFICATIONS */
.certs{padding:4rem 5%;text-align:center}
.cert-grid{display:flex;gap:1.5rem;justify-content:center;flex-wrap:wrap;margin-top:2rem}
.cert-card{background:var(--card);border:1px solid rgba(249,115,22,.2);border-radius:8px;padding:1.5rem 2rem;text-align:center;min-width:160px}
.cert-card .cert-icon{font-size:2.5rem;margin-bottom:.8rem}
.cert-card h4{font-family:'Barlow Condensed',sans-serif;font-size:1rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#fff}
.cert-card p{font-size:.8rem;color:var(--muted);margin-top:3px}

@media(max-width:768px){
  .ah-inner{grid-template-columns:1fr}
  .mini-videos{grid-template-columns:1fr 1fr}
}
</style>
@endpush

@section('content')

{{-- ══════════ ABOUT HERO ══════════ --}}
<div class="about-hero">
  <div class="ah-inner">
    <div class="ah-text fade-left">
      <div class="sec-tag">Who We Are</div>
      <h1>About <span>Mahalaxmi</span><br>Fabrication</h1>
      <p>Founded in 2009, Mahalaxmi Fabrication has grown from a small workshop in Ahmedabad to one of Gujarat's most trusted welding and structural fabrication companies.</p>
      <p>We bring together skilled craftsmanship, quality materials, and modern techniques to deliver exceptional results — on time, every time.</p>
      <div style="display:flex;gap:1rem;margin-top:1.5rem;flex-wrap:wrap">
        <a href="{{ route('contact') }}" class="btn-p">Contact Us</a>
        <a href="{{ route('gallery') }}" class="btn-o">Our Projects</a>
      </div>
    </div>
    <div class="ah-img fade-up">🔩</div>
  </div>
</div>

{{-- ══════════ VIDEO SECTION ══════════ --}}
<div class="video-section">
  <div class="inner">
    <div class="fade-up" style="text-align:center">
      <div class="sec-tag">Watch & Learn</div>
      <div class="sec-title">See Us <span>In Action</span></div>
      <p class="sec-sub">Watch how we turn raw steel into strong, beautiful structures</p>
    </div>
    <div class="main-video fade-up">
      <div class="video-thumb" id="mainVid" onclick="playVideo(this,'https://www.youtube.com/embed/TnZFj0JGFSo?autoplay=1')">
        <div class="play-btn">▶</div>
      </div>
      <div class="video-lbl">🎬 Mahalaxmi Fabrication — Workshop & Project Showcase</div>
    </div>
    <div class="mini-videos">
      <div class="mini-vid fade-up" onclick="playVideo(document.getElementById('mainVid'),'https://www.youtube.com/embed/TnZFj0JGFSo?autoplay=1')">
        <div class="mv-thumb">🔧<div class="mv-play">▶</div></div>
        <div class="mv-lbl">Steel Frame Build</div>
      </div>
      <div class="mini-vid fade-up" onclick="playVideo(document.getElementById('mainVid'),'https://www.youtube.com/embed/TnZFj0JGFSo?autoplay=1')">
        <div class="mv-thumb">⚡<div class="mv-play">▶</div></div>
        <div class="mv-lbl">TIG Welding Demo</div>
      </div>
      <div class="mini-vid fade-up" onclick="playVideo(document.getElementById('mainVid'),'https://www.youtube.com/embed/TnZFj0JGFSo?autoplay=1')">
        <div class="mv-thumb">🎨<div class="mv-play">▶</div></div>
        <div class="mv-lbl">Colour Coating Work</div>
      </div>
    </div>
  </div>
</div>

{{-- ══════════ TIMELINE ══════════ --}}
<div class="timeline-section">
  <div class="fade-up">
    <div class="sec-tag">Our Journey</div>
    <div class="sec-title">How We <span>Grew</span></div>
  </div>
  <div class="tl">
    @php
    $timeline = [
      ['year'=>'2009','title'=>'Founded in Ahmedabad','desc'=>'Started as a small workshop with 5 workers, specialising in basic welding and gates fabrication.'],
      ['year'=>'2012','title'=>'Expanded to Structural Work','desc'=>'Took on first large-scale industrial project — a warehouse steel structure in Naroda, Ahmedabad.'],
      ['year'=>'2016','title'=>'Added Colour Coating Unit','desc'=>'Installed a dedicated powder coating setup, offering complete finish services entirely in-house.'],
      ['year'=>'2019','title'=>'Expanded Team to 50+','desc'=>'Grew our workforce to over 50 skilled welders, fabricators and project managers.'],
      ['year'=>'2020','title'=>'500+ Projects Milestone','desc'=>'Crossed the 500 completed projects mark — a landmark achievement for our team.'],
      ['year'=>'2024','title'=>'Serving Multiple Cities','desc'=>'Now proudly serving clients across Ahmedabad, Gandhinagar, Vadodara, Surat, Rajkot and beyond.'],
    ];
    @endphp
    @foreach($timeline as $i => $t)
    <div class="tl-item fade-up">
      <div class="tl-dot">{{ $i+1 }}</div>
      <div class="yr">{{ $t['year'] }}</div>
      <h4>{{ $t['title'] }}</h4>
      <p>{{ $t['desc'] }}</p>
    </div>
    @endforeach
  </div>
</div>

{{-- ══════════ CERTIFICATIONS ══════════ --}}
<div class="certs">
  <div class="fade-up" style="text-align:center">
    <div class="sec-tag">Our Standards</div>
    <div class="sec-title">Quality <span>Certifications</span></div>
  </div>
  <div class="cert-grid">
    <div class="cert-card fade-up"><div class="cert-icon">🏆</div><h4>ISO Certified</h4><p>Quality Management</p></div>
    <div class="cert-card fade-up"><div class="cert-icon">🛡️</div><h4>Safety First</h4><p>Zero Incident Record</p></div>
    <div class="cert-card fade-up"><div class="cert-icon">⭐</div><h4>15+ Years</h4><p>Proven Experience</p></div>
    <div class="cert-card fade-up"><div class="cert-icon">✅</div><h4>Certified Welders</h4><p>All Staff Certified</p></div>
    <div class="cert-card fade-up"><div class="cert-icon">🔰</div><h4>Gujarat MSME</h4><p>Registered Business</p></div>
  </div>
</div>

{{-- ══════════ TEAM ══════════ --}}
<div class="team-section">
  <div class="fade-up" style="text-align:center;max-width:1100px;margin:0 auto">
    <div class="sec-tag">Our People</div>
    <div class="sec-title">Meet the <span>Team</span></div>
  </div>
  <div class="team-grid">
    @php
    $team = [
      ['icon'=>'👨‍🔧','name'=>'Rajesh Sharma','role'=>'Founder & Head Welder'],
      ['icon'=>'👷','name'=>'Suresh Patel','role'=>'Structural Engineer'],
      ['icon'=>'🧑‍🔧','name'=>'Kamlesh Verma','role'=>'Senior Fabricator'],
      ['icon'=>'👨‍💼','name'=>'Dinesh Mehta','role'=>'Project Manager'],
    ];
    @endphp
    @foreach($team as $m)
    <div class="tc fade-up">
      <div class="tc-avatar">{{ $m['icon'] }}</div>
      <div class="tc-info">
        <h4>{{ $m['name'] }}</h4>
        <p>{{ $m['role'] }}</p>
      </div>
    </div>
    @endforeach
  </div>
</div>

{{-- ══════════ CTA ══════════ --}}
<div class="cta-strip fade-up">
  <div>
    <h2>Have a Project in Mind?</h2>
    <p>Our team is ready to help you bring it to life.</p>
  </div>
  <a href="{{ route('contact') }}" class="btn-white">📞 Contact Us Today</a>
</div>

<footer>
  <div class="ft-logo">Mahalaxmi <span>Fabrication</span></div>
  <p>© {{ date('Y') }} Mahalaxmi Fabrication. All rights reserved.</p>
  <p>Ahmedabad, Gujarat, India</p>
</footer>

@endsection

@push('scripts')
<script>
function playVideo(container, src){
  const iframe = document.createElement('iframe');
  iframe.src = src;
  iframe.style.cssText = 'width:100%;height:100%;border:none;display:block;aspect-ratio:16/9';
  iframe.allow = 'autoplay; fullscreen';
  container.innerHTML = '';
  container.appendChild(iframe);
}
</script>
@endpush
