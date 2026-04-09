<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>@yield('title', 'Mahalaxmi Fabrication') — Welding & Structural Work</title>
<meta name="description" content="@yield('meta_desc', 'Mahalaxmi Fabrication — Expert welding, structural work, steel fabrication & colour coating in Ahmedabad, Gujarat.')"/>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:ital,wght@0,300;0,400;0,500;0,600;1,300&family=Barlow+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<style>
:root{
  --steel:#1a1f2e;--deep:#0d1117;--orange:#f97316;--amber:#fbbf24;
  --light:#f1f5f9;--muted:#94a3b8;--white:#fff;--card:#1e2535;
  --green:#22c55e;--red:#ef4444;--blue:#3b82f6;
}
*{margin:0;padding:0;box-sizing:border-box;scroll-behavior:smooth}
body{font-family:'Barlow',sans-serif;background:var(--deep);color:var(--light);overflow-x:hidden}

/* ─── NAV ─────────────────────────────── */
nav{position:sticky;top:0;z-index:200;background:rgba(13,17,23,.97);backdrop-filter:blur(16px);border-bottom:2px solid var(--orange)}
.nav-top{display:flex;align-items:center;justify-content:space-between;padding:0 5%;height:54px}
.logo{font-family:'Bebas Neue',sans-serif;font-size:1.55rem;letter-spacing:2px;color:var(--white);text-decoration:none}
.logo span{color:var(--orange)}
.nav-info{display:flex;gap:1.8rem;font-family:'Barlow Condensed',sans-serif;font-size:.78rem;letter-spacing:1px;color:var(--muted)}
.nav-info a{color:var(--muted);text-decoration:none;display:flex;align-items:center;gap:5px;transition:color .2s}
.nav-info a:hover{color:var(--orange)}
.nav-links-bar{background:rgba(249,115,22,.07);border-top:1px solid rgba(249,115,22,.15);display:flex;align-items:center}
.nav-links-bar a{
  font-family:'Barlow Condensed',sans-serif;font-size:.88rem;font-weight:600;
  color:var(--muted);text-decoration:none;letter-spacing:2px;text-transform:uppercase;
  padding:10px 24px;border-right:1px solid rgba(255,255,255,.05);transition:all .2s;position:relative;
}
.nav-links-bar a:hover,.nav-links-bar a.active{color:var(--white);background:rgba(249,115,22,.15)}
.nav-links-bar a.active::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:var(--orange)}
.nav-links-bar .admin-link{margin-left:auto;color:var(--orange)!important;border-right:none}

/* ─── BUTTONS ─────────────────────────── */
.btn-p{background:var(--orange);color:#fff;padding:13px 28px;font-family:'Barlow Condensed',sans-serif;font-size:.95rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;border:none;cursor:pointer;text-decoration:none;display:inline-block;clip-path:polygon(0 0,calc(100% - 10px) 0,100% 10px,100% 100%,10px 100%,0 calc(100% - 10px));transition:all .2s}
.btn-p:hover{background:#ea6b0a;transform:translateY(-2px);color:#fff}
.btn-o{background:transparent;color:var(--light);padding:13px 28px;font-family:'Barlow Condensed',sans-serif;font-size:.95rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;border:2px solid rgba(255,255,255,.3);cursor:pointer;text-decoration:none;display:inline-block;clip-path:polygon(0 0,calc(100% - 10px) 0,100% 10px,100% 100%,10px 100%,0 calc(100% - 10px));transition:all .2s}
.btn-o:hover{border-color:var(--orange);color:var(--orange)}

/* ─── SECTION HELPERS ──────────────────── */
.sec-tag{font-family:'Barlow Condensed',sans-serif;font-size:.78rem;letter-spacing:4px;text-transform:uppercase;color:var(--orange);margin-bottom:.5rem}
.sec-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(2rem,4.5vw,3.2rem);letter-spacing:2px;color:var(--white)}
.sec-title span{color:var(--orange)}
.sec-sub{color:var(--muted);font-size:1rem;margin-top:.5rem}

/* ─── CTA STRIP ─────────────────────────── */
.cta-strip{background:linear-gradient(135deg,var(--orange),#ea580c);padding:3.5rem 5%;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1.5rem}
.cta-strip h2{font-family:'Bebas Neue',sans-serif;font-size:clamp(1.8rem,3.5vw,2.5rem);letter-spacing:2px;color:#fff}
.cta-strip p{color:rgba(255,255,255,.85);font-size:1rem;margin-top:.3rem}
.btn-white{background:#fff;color:var(--orange);padding:13px 28px;font-family:'Barlow Condensed',sans-serif;font-size:1rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;border:none;cursor:pointer;border-radius:3px;transition:all .2s;text-decoration:none;display:inline-block;white-space:nowrap}
.btn-white:hover{background:var(--light);transform:translateY(-2px);color:var(--orange)}

/* ─── FOOTER ─────────────────────────────── */
footer{background:var(--deep);border-top:2px solid rgba(249,115,22,.3);padding:1.8rem 5%;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem}
.ft-logo{font-family:'Bebas Neue',sans-serif;font-size:1.4rem;letter-spacing:2px;color:#fff}
.ft-logo span{color:var(--orange)}
footer p{color:var(--muted);font-size:.82rem}

/* ─── FADE ANIMATION ─────────────────────── */
.fade-up{opacity:0;transform:translateY(28px);transition:opacity .65s ease,transform .65s ease}
.fade-up.vis{opacity:1;transform:translateY(0)}
.fade-left{opacity:0;transform:translateX(-28px);transition:opacity .65s ease,transform .65s ease}
.fade-left.vis{opacity:1;transform:translateX(0)}

/* ─── ALERTS ─────────────────────────────── */
.alert-success{background:rgba(34,197,94,.1);border:1px solid var(--green);color:var(--green);padding:12px 18px;border-radius:6px;margin-bottom:1.5rem;font-size:.95rem}
.alert-error{background:rgba(239,68,68,.1);border:1px solid var(--red);color:var(--red);padding:12px 18px;border-radius:6px;margin-bottom:1.5rem;font-size:.95rem}

@media(max-width:768px){
  .nav-info{display:none}
  .nav-links-bar a{padding:10px 14px;font-size:.78rem;letter-spacing:1px}
}
</style>
@stack('styles')
</head>
<body>

<nav>
  <div class="nav-top">
    <a href="{{ route('home') }}" class="logo">Mahalaxmi <span>Fabrication</span></a>
    <div class="nav-info">
      <a href="tel:+919876543210">📞 +91 98765 43210</a>
      <a href="mailto:info@mahalaxmifab.com">📧 info@mahalaxmifab.com</a>
      <span>📍 Ahmedabad, Gujarat</span>
    </div>
  </div>
  <div class="nav-links-bar">
    <a href="{{ route('home') }}"    class="{{ request()->routeIs('home')    ? 'active' : '' }}">🏠 Home</a>
    <a href="{{ route('about') }}"   class="{{ request()->routeIs('about')   ? 'active' : '' }}">👥 About Us</a>
    <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active' : '' }}">🖼 Gallery</a>
    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">📞 Contact</a>
    <a href="{{ route('admin.login') }}" class="admin-link">🔐 Admin</a>
  </div>
</nav>

@yield('content')

<script>
// Scroll fade-in
function checkFade(){
  document.querySelectorAll('.fade-up,.fade-left').forEach(el=>{
    if(el.getBoundingClientRect().top < window.innerHeight - 60) el.classList.add('vis');
  });
}
window.addEventListener('scroll', checkFade);
document.addEventListener('DOMContentLoaded', () => setTimeout(checkFade, 100));
</script>
@stack('scripts')
</body>
</html>
