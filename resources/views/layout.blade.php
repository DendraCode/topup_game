<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TopUp Game</title>
<style>
body{margin:0;font-family:system-ui,sans-serif;background:#111827;color:#f9fafb}
nav{display:flex;gap:16px;align-items:center;padding:14px 20px;background:#1f2937}
nav a{color:#facc15;text-decoration:none}
main{max-width:900px;margin:auto;padding:20px}
.card{background:#1f2937;border-radius:12px;padding:20px;margin-bottom:16px;animation:in .4s}
@keyframes in{from{opacity:0;transform:translateY(10px)}}
input,select,button{box-sizing:border-box;padding:10px;border-radius:8px;border:0;margin:4px 0}
.full input,.full select,.full button{width:100%}
button{background:#facc15;color:#111827;font-weight:600;cursor:pointer}
table{width:100%;border-collapse:collapse}
td,th{padding:8px;border-bottom:1px solid #374151;text-align:left}
.scroll{overflow-x:auto}
</style>
</head>
<body>
@auth
<nav>
  <b>TopUp Game</b>
  <a href="{{ route('dashboard') }}">Dashboard</a>
  @if(auth()->user()->role === 'admin') <a href="{{ route('admin.index') }}">Admin</a> @endif
  <form method="POST" action="{{ route('logout') }}" style="margin-left:auto">@csrf <button>Keluar</button></form>
</nav>
@endauth
<main>
  @if(session('ok')) <div class="card">{{ session('ok') }}</div> @endif
  @if($errors->any()) <div class="card">{{ $errors->first() }}</div> @endif
  @yield('content')
</main>
</body>
</html>