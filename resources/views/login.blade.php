@extends('layout')
@section('content')
<form method="POST" action="{{ route('login') }}" class="card full" style="max-width:340px;margin:60px auto">
  @csrf
  <h2>Masuk</h2>
  <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
  <div style="display:flex;gap:6px">
    <input type="password" name="password" id="pw" placeholder="Password" required>
    <button type="button" style="width:auto" aria-label="Tampilkan password"
      onclick="pw.type = pw.type === 'password' ? 'text' : 'password'">👁</button>
  </div>
  <button>Login</button>
  <p>Belum punya akun? <a style="color:#facc15" href="{{ route('register') }}">Daftar</a></p>
</form>
@endsection