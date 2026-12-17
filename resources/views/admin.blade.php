@extends('layout')
@section('content')
<form method="POST" action="{{ route('admin.game') }}" class="card">
  @csrf <input name="name" placeholder="Nama game baru" required> <button>Tambah Game</button>
</form>
<form method="POST" action="{{ route('admin.product') }}" class="card">
  @csrf
  <select name="game_id">@foreach($games as $g)<option value="{{ $g->id }}">{{ $g->name }}</option>@endforeach</select>
  <input name="name" placeholder="Nominal, mis. 86 Diamond" required>
  <input type="number" name="price" placeholder="Harga" required>
  <button>Tambah Nominal</button>
</form>
<div class="card scroll">
  <table>
    <tr><th>Pesanan</th><th>ID Player</th><th>Status</th><th>Aksi</th></tr>
    @foreach($orders as $o)
    <tr>
      <td>{{ $o->game_name }} - {{ $o->product_name }} ({{ $o->payment }})</td>
      <td>{{ $o->player_id }}</td>
      <td>{{ $o->status }}</td>
      <td style="display:flex;gap:6px">
        <form method="POST" action="{{ route('admin.status', $o) }}">@csrf @method('PATCH') <button>Sukses</button></form>
        <form method="POST" action="{{ route('admin.destroy', $o) }}" onsubmit="return confirm('Hapus dari daftar admin?')">@csrf @method('DELETE') <button>Hapus</button></form>
      </td>
    </tr>
    @endforeach
  </table>
</div>
@endsection