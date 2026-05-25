<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookModel;
use App\Models\AuthorModel;
use App\Models\GenreModel;
use App\Models\BorrowingModel;
use App\Models\UserModel;
use App\Exports\BorrowingExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function adminDashboard()
    {
        $totalBooks = BookModel::count();
        $totalAuthors = AuthorModel::count();
        $totalGenres = GenreModel::count();
        $totalBorrowings = BorrowingModel::where('status', 'borrowed')->count();

        $totalOverdue = BorrowingModel::where('due_at', '<', now())
            ->whereNull('returned_at')
            ->count();

        $recentBorrowings = BorrowingModel::with(['book', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentBooks = BookModel::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $categories = GenreModel::withCount('books')->get();
        $authors = AuthorModel::withCount('books')->get();
        $users = UserModel::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBooks', 'totalAuthors', 'totalGenres', 'totalBorrowings',
            'totalOverdue', 'recentBorrowings', 'recentBooks', 'categories', 'authors', 'users'
        ));
    }

    public function adminCreateBook()
    {
        $authors = AuthorModel::orderBy('name', 'asc')->get();
        $genres = GenreModel::orderBy('name', 'asc')->get();

        return view('admin.books.create', compact('authors', 'genres'));
    }

    public function adminStoreBook(Request $request)
    {
        $request->validate([
            'title'           => 'required|string|max:255',
            'isbn'            => 'required|string|unique:books,isbn',
            'author_id'       => 'required',
            'genre_id'        => 'required',
            'stock'           => 'required|integer',
            'available_stock' => 'required|integer',
            'published_year'  => 'nullable|integer',
            'cover_image'     => 'nullable|image|mimes:jpg,png,jpeg|max:10240',
        ]);

        $imageName = null;
        if ($request->hasFile('cover_image')) {
            $image = $request->file('cover_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
        }

        BookModel::create([
            'title'           => $request->title,
            'isbn'            => $request->isbn,
            'author_id'       => $request->author_id,
            'genre_id'        => $request->genre_id,
            'publisher'       => $request->publisher,
            'published_year'  => $request->published_year,
            'description'     => $request->description,
            'stock'           => $request->stock,
            'available_stock' => $request->available_stock,
            'location'        => $request->location,
            'cover_image'     => $imageName,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Buku berhasil disimpan!');
    }

    public function adminEditBook($id)
    {
        $book = BookModel::findOrFail($id);
        $categories = GenreModel::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    public function adminUpdateBook(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'stock' => 'required|numeric',
            'category_id' => 'required',
            'cover_image' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $book = BookModel::findOrFail($id);
        $book->title = $request->title;
        $book->stock = $request->stock;
        $book->genre_id = $request->category_id;

        if ($request->hasFile('cover_image')) {
            $imageName = time().'.'.$request->cover_image->extension();
            $request->cover_image->move(public_path('images'), $imageName);
            $book->cover_image = $imageName;
        }

        $book->save();
        return redirect()->route('admin.dashboard')->with('success', 'Buku berhasil diperbarui!');
    }

    public function adminDeleteBook($id)
    {
        $stock = $id;
        $book = BookModel::findOrFail($stock);
        $book->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Buku berhasil dihapus!');
    }

    public function adminCreateGenre()
    {
        return view('admin.genres.create');
    }

    public function adminStoreGenre(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:genres,name',
        ]);

        GenreModel::create([
            'name' => $request->name
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Genre baru berhasil ditambahkan!');
    }

    public function adminUpdateGenre(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:genres,name,' . $id,
        ]);

        $genre = GenreModel::findOrFail($id);
        $genre->name = $request->name;
        $genre->save();

        return redirect()->route('admin.dashboard')->with('success', 'Genre berhasil diperbarui!');
    }

    public function adminDeleteGenre($id)
    {
        $genre = GenreModel::findOrFail($id);
        $genre->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Genre berhasil dihapus!');
    }
    public function adminUsers()
    {
        $users = UserModel::orderBy('name', 'asc')->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function adminCreateUser()
    {
        return view('admin.users.create');
    }

    public function adminStoreUser(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role'     => 'required|in:admin,member,staff',
        ]);

        UserModel::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => $validated['password'],
            'role'     => $validated['role'],
        ]);

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan!');
    }

    public function adminExportUsers()
    {
        $users = UserModel::all();

        $pdf = Pdf::loadView('admin.users.pdf', compact('users'));

        return $pdf->download('daftar-pengguna-willread.pdf');
    }

    public function adminBorrowings(Request $request)
    {
        $query = BorrowingModel::with(['book', 'user']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($u) use ($search) {
                    $u->where('name', 'like', "%$search%");
                })->orWhereHas('book', function($b) use ($search) {
                    $b->where('title', 'like', "%$search%");
                });
            });
        }

        if ($request->has('status') && $request->status != '') {
            if ($request->status == 'returned') {
                $query->whereNotNull('returned_at');
            } elseif ($request->status == 'borrowed') {
                $query->whereNull('returned_at')->where('due_at', '>=', now());
            } elseif ($request->status == 'overdue') {
                $query->whereNull('returned_at')->where('due_at', '<', now());
            }
        }

        $borrowings = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.borrowings.index', compact('borrowings'));
    }

    public function adminExportBorrowings()
    {
        return Excel::download(new BorrowingExport, 'laporan-peminjaman-' . date('d-m-Y') . '.xlsx');
    }

    public function adminStoreAuthor(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:author,name',
        ]);

        AuthorModel::create([
            'name' => $request->name
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Penulis baru berhasil ditambahkan!');
    }

    public function adminUpdateAuthor(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:author,name,' . $id,
            'verified' => 'required',
        ]);

        $author = AuthorModel::findOrFail($id);
        $author->name = $request->name;
        $author->verified = $request->verified;
        $author->save();

        return redirect()->route('admin.dashboard')->with('success', 'Penulis berhasil diperbarui!');
    }

    public function adminDeleteAuthor($id)
    {
        $author = AuthorModel::findOrFail($id);
        $author->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Penulis berhasil dihapus!');
    }
}
