<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // Menampilkan data
    public function index() {
        $categories = Categories::all();

        return view('admin.category.index', compact('categories'));
    }

    // Menambahkan data kategori
    public function store(Request $request) {
        // dd($request->all());

        // validasi apakah datanya benar dan sesuai harapan
        $request->validate([
            'name' => 'required|string|max:225'
        ], 
         [
            'name.required' => 'Nama kategori wajib diisi',
            'name.string' => 'Nama harus berupa teks',
         ]);
        
        // proses menyimpan dalam data base
        Categories::create ([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan');
        // with('success', 'Kategori berhasil ditambahkan') -> ini data session
    }

    // Update data
    public function update(Request $request, $id) {
         // validasi apakah datanya benar dan sesuai harapan
         $request->validate([
            'name' => 'required|string|max:225'
        ], 
         [
            'name.required' => 'Nama kategori wajib diisi',
            'name.string' => 'Nama harus berupa teks',
         ]);
        
        // pengecekan id, apakah datanya ada atau tidak
        $category = Categories::findOrFail($id);

        // perubahan dalam database
        $category->update ([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return back()->with('success', 'Kategori berhasil diubah');
        // with('success', 'Kategori berhasil ditambahkan') -> ini data session
    }

    // Hapus category
    public function destroy($id) {

        // cek data
        $category = Categories::findOrFail($id);

        // menghapus data
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus');
    }
}
