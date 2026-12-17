<?php
namespace App\Http\Controllers;
use App\Models\{Game, Product, Transaction};
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin', [
            'games' => Game::all(),
            'orders' => Transaction::where('hidden_admin', false)->latest()->get(),
        ]);
    }

    public function game(Request $r)
    {
        Game::create($r->validate(['name' => 'required|max:100']));
        return back()->with('ok', 'Game ditambahkan.');
    }

    public function product(Request $r)
    {
        Product::create($r->validate([
            'game_id' => 'required|exists:games,id',
            'name' => 'required|max:100',
            'price' => 'required|integer|min:1000',
        ]));
        return back()->with('ok', 'Nominal ditambahkan.');
    }

    public function status(Transaction $transaction)
    {
        $transaction->update(['status' => 'Sukses']);
        return back();
    }

    // Hanya disembunyikan dari admin, riwayat user tetap ada
    public function destroy(Transaction $transaction)
    {
        $transaction->update(['hidden_admin' => true]);
        return back();
    }
}