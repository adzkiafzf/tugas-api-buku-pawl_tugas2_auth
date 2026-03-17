<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Http\Resources\BookResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    public function index() {
        $books = Book::latest()->paginate(5);
        return new BookResource(true, 'Daftar Buku', $books);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'title'     => 'required',
            'author'    => 'required',
            'publisher' => 'required',
            'year'      => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $book = Book::create($request->all());
        return new BookResource(true, 'Buku Berhasil Ditambahkan!', $book);
    }

    public function show($id) {
        $book = Book::find($id);
        if($book) {
            return new BookResource(true, 'Detail Buku', $book);
        }
        return response()->json(['message' => 'Buku tidak ditemukan'], 404);
    }

    public function update(Request $request, $id) {
        $book = Book::find($id);
        $book->update($request->all());
        return new BookResource(true, 'Buku Berhasil Diupdate!', $book);
    }

    public function destroy($id) {
        $book = Book::find($id);
        $book->delete();
        return new BookResource(true, 'Buku Berhasil Dihapus!', null);
    }
}

