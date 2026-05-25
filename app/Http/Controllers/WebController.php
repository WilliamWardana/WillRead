<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\BookModel;
use App\Models\AuthorModel;
use App\Models\GenreModel;
use App\Models\BorrowingModel;
use App\Models\UserModel;
use App\Exports\BorrowingExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;

class WebController extends Controller
{
    public function dashboard()
    {
        $books = BookModel::with(['author', 'genre'])->get();
        $authors = AuthorModel::all();
        $genres = GenreModel::whereHas('books')->get();

        return view('dashboard', compact('books', 'authors', 'genres'));
    }

    public function collection()
    {
        $collection = Auth::user()->books()->with(['genre', 'author'])->get();

        return view('collection', compact('collection'));
    }

    public function addCollection($id)
    {
        $user = Auth::user();
        $user->books()->syncWithoutDetaching([$id]);

        return back()->with('success', 'Buku berhasil ditambahkan ke koleksi!');
    }

    public function removeCollection($id)
    {
        $user = Auth::user();
        $user->books()->detach($id);

        return back()->with('success', 'Buku berhasil dihapus dari koleksi!');
    }

    public function borrowing()
    {
        $borrowings = BorrowingModel::where('user_id', Auth::id())
                    ->with('book')
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('borrowing', compact('borrowings'));
    }

    public function borrowCreate($id)
    {
        $book = BookModel::with('genre')->findOrFail($id);

        $borrowDate = Carbon::now()->format('Y-m-d');
        $maxReturnDate = Carbon::now()->addDays(7)->format('Y-m-d');

        return view('borrow-create', compact('book', 'borrowDate', 'maxReturnDate'));
    }

    public function borrowStore(Request $request)
    {
        $maxDate = Carbon::now()->addDays(7)->format('Y-m-d');

        $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date|before_or_equal:' . $maxDate,
        ]);

        BorrowingModel::create([
            'user_id'     => Auth::id(),
            'book_id'     => $request->book_id,
            'borrowed_at' => $request->borrow_date,
            'due_at'      => $request->return_date,
            'status'      => 'borrowed',
        ]);

        return redirect()->route('dashboard')->with('success', 'Buku berhasil dipinjam!');
    }

    public function returnBook($id)
    {
        $loan = BorrowingModel::findOrFail($id);

        // Alur 1: Dari Borrowed ke Waiting (Aksi User)
        if ($loan->status == 'borrowed') {
            $loan->update(['status' => 'waiting']);
            return back()->with('success', 'Permintaan pengembalian dikirim!');
        }

        // Alur 2: Dari Waiting ke Returned (Aksi Admin)
        if ($loan->status == 'waiting') {
            $loan->update([
                'status' => 'returned',
                'returned_at' => now()
            ]);
            return back()->with('success', 'Buku resmi dikembalikan!');
        }

        return back()->with('error', 'Status tidak valid.');
    }

    public function authorBooks($id)
    {
        $author = AuthorModel::with('books.genre')->findOrFail($id);

        return view('author-books', compact('author'));
    }
}
