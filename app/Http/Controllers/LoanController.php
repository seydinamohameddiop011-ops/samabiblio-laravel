<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::all();
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $users = User::where('role', 'member')->get();
        $books = Book::all();
        return view('loans.create', compact('users', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
        ]);

        $actifs = Loan::where('user_id', $request->user_id)->whereNull('returned_at');

        if ((clone $actifs)->count() >= 3) {
            return back()->withErrors('Cet adhérent a déjà 3 emprunts en cours.');
        }

        if ((clone $actifs)->where('due_at', '<', now())->exists()) {
            return back()->withErrors('Cet adhérent a un livre en retard.');
        }

        $book = Book::findOrFail($request->book_id);

        if ($book->loans()->whereNull('returned_at')->count() >= $book->copies) {
            return back()->withErrors('Aucun exemplaire disponible.');
        }

        Loan::create([
            'user_id' => $request->user_id,
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'due_at' => now()->addDays(14),
        ]);

        return redirect()->route('loans.index');
    }

    public function returnBook(Loan $loan)
    {
        $loan->update(['returned_at' => now()]);
        return redirect()->route('loans.index');
    }

    public function destroy(Loan $loan)
    {
        if (! $loan->returned_at) {
            return back()->withErrors("Rendez d'abord le livre.");
        }

        $loan->delete();
        return redirect()->route('loans.index');
    }
}