<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Comic;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // USER - list peminjaman
    public function userIndex()
    {
        $loans = Loan::with('comic')
            ->where('user_id', auth()->id())
            ->get();

        return view('user.loan.index', compact('loans'));
    }

    // USER - pinjam komik
    public function store(Comic $comic)
    {
        if ($comic->stok < 1) {
            return back()->with('error', 'Stok habis');
        }

        Loan::create([
            'user_id' => auth()->id(),
            'comic_id' => $comic->id,
            'tanggal_pinjam' => now(),
            'status' => 'dipinjam'
        ]);

        $comic->decrement('stok');

        return back()->with('success', 'Komik berhasil dipinjam');
    }

    // ADMIN - list peminjaman
    public function index()
    {
        $loans = Loan::with(['comic', 'user'])->get();
        return view('admin.loan.index', compact('loans'));
    }

    // ADMIN - pengembalian
    public function update(Loan $loan)
    {
        $loan->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now()
        ]);

        $loan->comic->increment('stok');

        return back()->with('success', 'Komik dikembalikan');
    }
}
