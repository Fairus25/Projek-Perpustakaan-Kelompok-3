<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['member', 'user', 'books'])
            ->latest()
            ->get();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = Member::orderBy('name')->get();
        $books   = Book::where('stock', '>', 0)->orderBy('title')->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id'  => 'required|exists:members,id',
            'book_ids'   => 'required|array|min:1',
            'book_ids.*' => 'distinct|exists:books,id',
        ], [
            'member_id.required' => 'Anggota harus dipilih.',
            'book_ids.required'  => 'Pilih minimal satu buku.',
            'book_ids.min'       => 'Pilih minimal satu buku.',
        ]);

        DB::transaction(function () use ($validated) {
            // Kunci baris buku agar tidak ada transaksi lain yang mengubah stok bersamaan
            $books = Book::whereIn('id', $validated['book_ids'])
                ->lockForUpdate()
                ->get();

            foreach ($books as $book) {
                if ($book->stock < 1) {
                    // Exception ini membatalkan (rollback) seluruh transaksi
                    throw ValidationException::withMessages([
                        'book_ids' => "Stok buku \"{$book->title}\" habis.",
                    ]);
                }
            }

            $borrowing = Borrowing::create([
                'user_id'     => Auth::id(),
                'member_id'   => $validated['member_id'],
                'borrowed_at' => now()->toDateString(),
                'due_date'    => now()->addDays(7)->toDateString(),
                'returned_at' => null,
                'status'      => 'borrowed',
            ]);

            $borrowing->books()->attach($books->pluck('id')->all());

            foreach ($books as $book) {
                $book->decrement('stock');
            }
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Transaksi peminjaman berhasil disimpan.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member', 'user', 'books.category']);

        return view('borrowings.show', compact('borrowing'));
    }

    public function returnBook(Borrowing $borrowing)
    {
    DB::transaction(function () use ($borrowing) {
        // Kunci baris transaksi, lalu baca ulang statusnya dari database
        $current = Borrowing::whereKey($borrowing->id)
            ->lockForUpdate()
            ->firstOrFail();

        // Anti-ganda: transaksi yang sudah dikembalikan ditolak
        if ($current->status === 'returned') {
            throw ValidationException::withMessages([
                'borrowing' => 'Transaksi ini sudah dikembalikan sebelumnya.',
            ]);
        }

        $current->update([
            'returned_at' => now()->toDateString(),
            'status'      => 'returned',
        ]);

        // Kunci baris buku, lalu tambah stok masing-masing +1
        $books = Book::whereIn('id', $current->books()->pluck('books.id'))
            ->lockForUpdate()
            ->get();

        foreach ($books as $book) {
            $book->increment('stock');
        }
    });

    return redirect()
        ->route('borrowings.index')
        ->with('success', 'Buku berhasil dikembalikan.');
    }
}