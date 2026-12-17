@extends('layout')
@section('content')
<form method="POST" action="{{ route('register') }}" class="card full" style="max-width:340px;margin:60px auto">
  @csrf
  <h2>Daftar</h2>
  <input name="name" placeholder="Nama" value="{{ old('name') }}" required>
  <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
  <input type="password" name="password" placeholder="Password (min. 8)" required>
  <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
  <button>Daftar</button>
</form>
@endsection