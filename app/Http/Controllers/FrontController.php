<?php

namespace App\Http\Controllers;
use App\Models\Book;
use App\Models\Categories;
use Illuminate\Http\Request;
use App\Http\Requests\BookRequest;
use App\Models\Borrowing;

class FrontController extends Controller
{
    public function index() {
        //get data book
        $books = Book::latest()->take(3)->get();
        return view('welcome', compact('books'));
    }

    // All Books Page
    public function allBooks()
{
    $categories = Categories::with('books')->get();
    return view('front.allbooks', compact('categories'));
}

    // Detail
    public function detail($id) {
        $books = Book::findOrFail($id);
        return view('front.detail', compact('books'));
    }

    //create data peminjaman
    public function borrow($id, Request $request) {
        // dd($request->all());

        // data yang diambil dari form input peminjaman
        $request->validate([
            'name' => 'required|string|max:225',
            'number' => 'required|string|max:225',
            'duration' => 'required|integer|in:3,7,12',
        ], [
            'name.required' => 'Nama wajib diisi',
            'number.required' => 'Nomor wajib diisi' 
        ]);

        // data durasi diubah kedalam jenis data integer
        $duration = (int) $request->input('duration');
        $borrowDate = now();
        $returnDate = now()->addDays($duration);
        $code = strtoupper(uniqid('BRW-'));

        // cek stok buku
        $book = Book::findOrFail($id);
        if ($book->stock <= 0) {
            return redirect()->back()->with('error', 'Maaf Stoknya Habis');
        }

        // simpan data peminjaman ke database
        Borrowing::create([
            'book_id'   => $id,
            'name'      => $request->input('name'),
            'number'     => $request->input('number'),
            'duration'  => $duration,
            'borrow_date' => $borrowDate,
            'return_date' => $returnDate,
            'code'      => $code,
            'status'    => 'pending',
        ]);

        //mengurangi stok buku
        $book->decrement('stock');
        return redirect()->route('book.detail.front', $book->id)->with([
            'borrow_success'    => true,
            'borrow_code'       => $code,
            'borrow_name'       => $request->input('name'),
            'borrow_duration'   => $duration,
            'borrow_return'     => $returnDate->translatedFormat('d F Y'),
        ]);
    }

}
