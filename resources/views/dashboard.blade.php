@extends('layout')
@section('content')
<h2>Halo, {{ auth()->user()->name }}</h2>
<form method="POST" action="{{ route('topup') }}" class="card full">
  @csrf
  <h3>Top Up</h3>
  <select name="product_id" required>
    <option value="">Pilih game dan nominal</option>
    @foreach($games as $g)
      <optgroup label="{{ $g->name }}">
        @foreach($g->products as $p)
          <option value="{{ $p->id }}">{{ $p->name }} - Rp{{ number_format($p->price, 0, ',', '.') }}</option>
        @endforeach
      </optgroup>
    @endforeach
  </select>
  <input name="player_id" placeholder="ID Player (dan Server)" required>
  <select name="payment"><option>QRIS</option><option>Transfer Bank</option><option>E-Wallet</option></select>
  <button>Beli Sekarang</button>
</form>
<div class="card scroll">
  <h3>Riwayat</h3>
  <table>
    <tr><th>Game</th><th>Item</th><th>Harga</th><th>Status</th></tr>
    @forelse($history as $t)
      <tr><td>{{ $t->game_name }}</td><td>{{ $t->product_name }}</td><td>Rp{{ number_format($t->price, 0, ',', '.') }}</td><td>{{ $t->status }}</td></tr>
    @empty
      <tr><td colspan="4">Belum ada transaksi.</td></tr>
    @endforelse
  </table>
</div>
@endsection