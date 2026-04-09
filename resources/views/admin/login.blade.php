<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Admin Login — Mahalaxmi Fabrication</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;500;600&family=Barlow+Condensed:wght@500;600;700&display=swap" rel="stylesheet"/>
<style>
  :root{--steel:#1a1f2e;--deep:#0d1117;--orange:#f97316;--amber:#fbbf24;--light:#f1f5f9;--muted:#94a3b8;--card:#1e2535;--red:#ef4444;}
  *{margin:0;padding:0;box-sizing:border-box}
  body{font-family:'Barlow',sans-serif;background:var(--deep);color:var(--light);min-height:100vh;display:flex;align-items:center;justify-content:center;}
  .grid-bg{position:fixed;inset:0;background-image:linear-gradient(rgba(249,115,22,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(249,115,22,.05) 1px,transparent 1px);background-size:60px 60px;pointer-events:none}
  .card{background:var(--card);border:1px solid rgba(249,115,22,.25);border-radius:10px;padding:3rem;width:100%;max-width:420px;position:relative;overflow:hidden;z-index:1}
  .card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--orange),var(--amber))}
  .logo{font-family:'Bebas Neue',sans-serif;font-size:1.8rem;letter-spacing:2px;color:var(--white);margin-bottom:.25rem}
  .logo span{color:var(--orange)}
  .sub{color:var(--muted);font-size:.88rem;margin-bottom:2rem}
  .fg{margin-bottom:1.1rem}
  .fg label{display:block;font-family:'Barlow Condensed',sans-serif;font-size:.78rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:5px}
  .fg input{width:100%;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1);color:var(--light);padding:11px 14px;font-family:'Barlow',sans-serif;font-size:.95rem;border-radius:4px;outline:none;transition:border-color .2s}
  .fg input:focus{border-color:var(--orange)}
  .btn{width:100%;background:var(--orange);color:#fff;padding:14px;font-family:'Bebas Neue',sans-serif;font-size:1.15rem;letter-spacing:3px;border:none;cursor:pointer;border-radius:4px;margin-top:.5rem;transition:all .2s}
  .btn:hover{background:#ea6b0a;transform:translateY(-2px)}
  .err{background:rgba(239,68,68,.1);border:1px solid var(--red);color:var(--red);padding:9px 12px;border-radius:4px;font-size:.85rem;margin-bottom:1rem}
  a.back{display:block;text-align:center;margin-top:1rem;color:var(--muted);font-size:.85rem;text-decoration:none;font-family:'Barlow Condensed',sans-serif;letter-spacing:1px;text-transform:uppercase}
  a.back:hover{color:var(--orange)}
</style>
</head>
<body>
<div class="grid-bg"></div>
<div class="card">
  <div class="logo">🔐 Admin <span>Login</span></div>
  <p class="sub">Mahalaxmi Fabrication — Management Panel</p>

  @if($errors->any())
    <div class="err">❌ {{ $errors->first() }}</div>
  @endif

  @if(session('error'))
    <div class="err">❌ {{ session('error') }}</div>
  @endif

  <form method="POST" action="{{ route('admin.login.post') }}">
    @csrf
    <div class="fg">
      <label>Email</label>
      <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@mahalaxmifab.com" required autofocus/>
    </div>
    <div class="fg">
      <label>Password</label>
      <input type="password" name="password" placeholder="••••••••" required/>
    </div>
    <button type="submit" class="btn">Login to Dashboard →</button>
  </form>

  <a href="{{ route('home') }}" class="back">← Back to Website</a>
</div>
</body>
</html>
