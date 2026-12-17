<?php
namespace App\Http\Controllers;
use App\Models\{Game, Product, Transaction};
use Illuminate\Http\Request;

class TopupController extends Controller
{
    public function dashboard(Request $r)
    {
        return view('dashboard', [
            'games' => Game::with('products')->get(),
            'history' => Transaction::where('user_id', $r->user()->id)->latest()->get(),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'product_id' => 'required|exists:products,id',
            'player_id' => 'required|max:50',
            'payment' => 'required|in:QRIS,Transfer Bank,E-Wallet',
        ]);
        // Harga diambil dari database, bukan dari form
        $p = Product::with('game')->findOrFail($data['product_id']);
        Transaction::create([
            'user_id' => $r->user()->id,
            'game_name' => $p->game->name,
            'product_name' => $p->name,
            'price' => $p->price,
            'player_id' => $data['player_id'],
            'payment' => $data['payment'],
        ]);
        return back()->with('ok', 'Pesanan dibuat, menunggu konfirmasi.');
    }
}