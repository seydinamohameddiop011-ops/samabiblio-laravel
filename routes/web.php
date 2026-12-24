<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController, BookController, CategoryController, AuthorController, LoanController};
use App\Models\{Book, Author, Category, Loan, User};

Route::view('/login', 'auth.login')->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::get('/catalogue', function (Request $request) {
    $books = Book::with('author', 'category', 'loans')
        ->when($request->q, fn ($query, $q) => $query->where(fn ($s) => $s
            ->where('title', 'like', "%$q%")
            ->orWhereHas('author', fn ($a) => $a->where('first_name', 'like', "%$q%")->orWhere('last_name', 'like', "%$q%"))))
        ->when($request->category, fn ($query, $c) => $query->where('category_id', $c))
        ->paginate(8)->withQueryString();
    $categories = Category::all();
    return view('catalogue', compact('books', 'categories'));
})->name('catalogue');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        if (auth()->user()->role === 'member') {
            return redirect()->route('loans.mine');
        }
        return view('dashboard', [
            'stats' => [
                '📚 Livres' => Book::count(),
                '👥 Adhérents' => User::where('role', 'member')->count(),
                '🔄 Emprunts en cours' => Loan::whereNull('returned_at')->count(),
                '⏰ En retard' => Loan::whereNull('returned_at')->where('due_at', '<', now())->count(),
            ],
            'loans' => Loan::with('user', 'book')->latest()->take(5)->get(),
        ]);
    })->name('dashboard');

    Route::get('/mes-emprunts', function () {
        $loans = Loan::with('book')->where('user_id', auth()->id())->latest()->get();
        return view('loans.mine', compact('loans'));
    })->name('loans.mine');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::view('/settings', 'auth.settings')->name('settings');
    Route::put('/settings', [AuthController::class, 'update'])->name('settings.update');
});

Route::middleware(['auth', 'role:admin,librarian'])->group(function () {
    Route::resource('books', BookController::class)->except('show');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('authors', AuthorController::class)->except('show');

    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::patch('/loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
    Route::delete('/loans/{loan}', [LoanController::class, 'destroy'])->name('loans.destroy');

    Route::get('/loans/overdue', function () {
        $loans = Loan::with('user', 'book')->whereNull('returned_at')->where('due_at', '<', now())->orderBy('due_at')->get();
        return view('loans.overdue', compact('loans'));
    })->name('loans.overdue');

    Route::post('/members', function (Request $request) {
        $data = $request->validate(['name' => 'required|unique:users', 'email' => 'required|email|unique:users']);
        User::create($data + ['password' => \Illuminate\Support\Str::random(20)]);
        return back()->with('success', 'Adhérent ajouté.');
    })->name('members.store');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users', fn () => view('users', ['users' => User::all()]))->name('users.index');
    Route::post('/users', function (Request $request) {
        $data = $request->validate([
            'name' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,librarian,member',
        ]);
        User::forceCreate($data);
        return back()->with('success', 'Compte créé.');
    })->name('users.store');
});