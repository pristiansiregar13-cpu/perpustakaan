<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['member', 'book'])->latest()->get();
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $members = Member::orderBy('nama')->get();
        $books = Book::where('stok', '>', 0)->orderBy('judul')->get();
        return view('loans.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'tgl_pinjam' => 'required|date',
            'tgl_jatuh_tempo' => 'required|date|after_or_equal:tgl_pinjam',
        ]);

        $book = Book::findOrFail($data['book_id']);
        if ($book->stok < 1) {
            return back()->withErrors(['book_id' => 'Stok buku habis'])->withInput();
        }

        DB::transaction(function () use ($data, $book) {
            Loan::create($data);
            $book->decrement('stok');
        });

        return redirect()->route('loans.index')->with('success', 'Peminjaman dicatat');
    }

    public function returnBook(Loan $loan)
    {
        if ($loan->status === 'dikembalikan') {
            return back();
        }

        DB::transaction(function () use ($loan) {
            $loan->update([
                'tgl_kembali' => now()->toDateString(),
                'status' => 'dikembalikan',
            ]);
            $loan->book->increment('stok');
        });

        return redirect()->route('loans.index')->with('success', 'Buku dikembalikan');
    }
}