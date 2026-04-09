<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>@yield('title','Dashboard') — Admin Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;500;600&family=Barlow+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<style>
:root{--steel:#1a1f2e;--deep:#0d1117;--orange:#f97316;--amber:#fbbf24;--light:#f1f5f9;--muted:#94a3b8;--white:#fff;--card:#1e2535;--green:#22c55e;--red:#ef4444;--blue:#3b82f6}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Barlow',sans-serif;background:var(--deep);color:var(--light);min-height:100vh;display:flex;flex-direction:column}
.adm-top{background:rgba(13,17,23,.97);border-bottom:2px solid var(--orange);padding:0 4%;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100}
.adm-top .logo{font-family:'Bebas Neue',sans-serif;font-size:1.4rem;letter-spacing:2px;color:#fff}
.adm-top .logo span{color:var(--orange)}
.adm-top-right{display:flex;align-items:center;gap:1rem}
.adm-top-right a{color:var(--muted);font-family:'Barlow Condensed',sans-serif;font-size:.85rem;font-weight:600;text-decoration:none;letter-spacing:1px;text-transform:uppercase;transition:color .2s}
.adm-top-right a:hover{color:var(--orange)}
.logout-btn{background:rgba(239,68,68,.1);border:1px solid var(--red);color:var(--red);padding:7px 16px;font-family:'Barlow Condensed',sans-serif;font-size:.82rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;cursor:pointer;border-radius:4px;transition:all .2s}
.logout-btn:hover{background:var(--red);color:#fff}
.adm-body{display:flex;flex:1}
.adm-side{width:220px;background:var(--steel);border-right:1px solid rgba(255,255,255,.06);padding:1.5rem 0;flex-shrink:0;min-height:calc(100vh - 64px)}
.adm-side a{display:flex;align-items:center;gap:10px;padding:12px 1.5rem;color:var(--muted);font-family:'Barlow Condensed',sans-serif;font-size:.92rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;text-decoration:none;transition:all .2s;border-left:3px solid transparent}
.adm-side a:hover,.adm-side a.active{color:#fff;background:rgba(249,115,22,.1);border-left-color:var(--orange)}
.adm-side .divider{height:1px;background:rgba(255,255,255,.06);margin:.75rem 0}
.adm-main{flex:1;padding:2rem 3%;overflow:auto}
.adm-main h1{font-family:'Bebas Neue',sans-serif;font-size:2rem;letter-spacing:2px;color:#fff;margin-bottom:1.5rem}
.alert-success{background:rgba(34,197,94,.1);border:1px solid var(--green);color:var(--green);padding:10px 16px;border-radius:6px;margin-bottom:1.2rem;font-size:.9rem}
.alert-error{background:rgba(239,68,68,.1);border:1px solid var(--red);color:var(--red);padding:10px 16px;border-radius:6px;margin-bottom:1.2rem;font-size:.9rem}
/* tables */
.adm-table{width:100%;border-collapse:collapse;font-size:.88rem}
.adm-table th{background:rgba(249,115,22,.1);font-family:'Barlow Condensed',sans-serif;font-size:.75rem;letter-spacing:2px;text-transform:uppercase;color:var(--orange);padding:11px 14px;text-align:left;border-bottom:1px solid rgba(249,115,22,.2)}
.adm-table td{padding:11px 14px;border-bottom:1px solid rgba(255,255,255,.04)}
.adm-table tr:hover td{background:rgba(255,255,255,.02)}
.badge-new{background:rgba(34,197,94,.15);border:1px solid var(--green);color:var(--green);font-size:.68rem;padding:2px 8px;border-radius:2px;font-family:'Barlow Condensed',sans-serif;letter-spacing:1px;text-transform:uppercase;white-space:nowrap}
.badge-read{background:rgba(148,163,184,.08);border:1px solid rgba(148,163,184,.25);color:var(--muted);font-size:.68rem;padding:2px 8px;border-radius:2px;font-family:'Barlow Condensed',sans-serif;letter-spacing:1px;text-transform:uppercase;white-space:nowrap}
/* action buttons */
.act{display:inline-flex;padding:5px 11px;font-family:'Barlow Condensed',sans-serif;font-size:.75rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;cursor:pointer;border-radius:3px;border:1px solid;transition:all .2s;text-decoration:none;gap:4px;align-items:center}
.act-view{color:var(--blue);border-color:var(--blue)}
.act-view:hover{background:var(--blue);color:#fff}
.act-edit{color:var(--orange);border-color:var(--orange)}
.act-edit:hover{background:var(--orange);color:#fff}
.act-del{color:var(--red);border-color:var(--red);background:transparent}
.act-del:hover{background:var(--red);color:#fff}
.act-grp{display:flex;gap:5px;flex-wrap:wrap}
/* forms */
.adm-card{background:var(--card);border:1px solid rgba(249,115,22,.15);border-radius:8px;padding:2rem;position:relative;overflow:hidden;margin-bottom:1.5rem}
.adm-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--orange),var(--amber))}
.fg{margin-bottom:1.1rem}
.fg label{display:block;font-family:'Barlow Condensed',sans-serif;font-size:.75rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:5px}
.fg input,.fg textarea,.fg select{width:100%;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1);color:var(--light);padding:11px 13px;font-family:'Barlow',sans-serif;font-size:.95rem;border-radius:4px;outline:none;transition:border-color .2s}
.fg input:focus,.fg textarea:focus,.fg select:focus{border-color:var(--orange)}
.fg textarea{min-height:100px;resize:vertical}
.fg select option{background:var(--steel)}
.fg-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.sbtn{background:var(--orange);color:#fff;padding:12px 28px;font-family:'Barlow Condensed',sans-serif;font-size:1rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;border:none;cursor:pointer;border-radius:4px;transition:all .2s;text-decoration:none;display:inline-block}
.sbtn:hover{background:#ea6b0a;transform:translateY(-2px)}
.sbtn-sm{background:var(--orange);color:#fff;padding:9px 18px;font-family:'Barlow Condensed',sans-serif;font-size:.85rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;border:none;cursor:pointer;border-radius:4px;transition:all .2s;display:inline-flex;align-items:center;gap:6px;text-decoration:none}
.sbtn-sm:hover{background:#ea6b0a}
.drop-zone{border:2px dashed rgba(249,115,22,.3);border-radius:8px;padding:2rem;text-align:center;cursor:pointer;transition:all .2s;grid-column:1/-1}
.drop-zone:hover{border-color:var(--orange);background:rgba(249,115,22,.05)}
.drop-zone p{color:var(--muted);font-size:.9rem}
.dz-icon{font-size:2rem;margin-bottom:.5rem;color:var(--orange)}
</style>
@stack('styles')
</head>
<body>

<div class="adm-top">
  <div class="logo">Mahalaxmi <span>Admin</span></div>
  <div class="adm-top-right">
    <a href="{{ route('home') }}" target="_blank">🌐 View Site</a>
    <form method="POST" action="{{ route('admin.logout') }}" style="display:inline">
      @csrf
      <button type="submit" class="logout-btn">⏻ Logout</button>
    </form>
  </div>
</div>

<div class="adm-body">
  <div class="adm-side">
    <a href="{{ route('admin.dashboard') }}"       class="{{ request()->routeIs('admin.dashboard')       ? 'active' : '' }}">📊 Dashboard</a>
    <a href="{{ route('admin.inquiries.index') }}"  class="{{ request()->routeIs('admin.inquiries.*')     ? 'active' : '' }}">📥 Inquiries</a>
    <a href="{{ route('admin.gallery.index') }}"    class="{{ request()->routeIs('admin.gallery.*')       ? 'active' : '' }}">🖼 Gallery</a>
    <div class="divider"></div>
    <a href="{{ route('home') }}" target="_blank">🌐 View Website</a>
  </div>
  <div class="adm-main">
    @if(session('success'))<div class="alert-success">✅ {{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert-error">❌ {{ session('error') }}</div>@endif
    @yield('admin-content')
  </div>
</div>

@stack('scripts')
</body>
</html>
