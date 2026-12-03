<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookController extends Controller
{
    // GET /api/books - semua buku (publik)
    public function index()
    {
        return response()->json(Book::latest()->get());
    }

    // POST /api/books - tambah buku (wajib login)
    public function store(StoreBookRequest $request)
    {
        $data = $request->safe()->only([
            'judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok',
        ]);

        if ($request->hasFile('cover')) {
            $data = [...$data, ...$this->storeCover($request->file('cover'))];
        }

        $book = Book::create($data);

        return response()->json($book, 201);
    }

    // GET /api/books/{id} - satu buku (publik)
    public function show($id)
    {
        return response()->json($this->findBook($id));
    }

    // PATCH /api/books/{id} - ubah buku (wajib login)
    // Untuk upload cover gunakan POST + _method=PATCH.
    public function update(UpdateBookRequest $request, $id)
    {
        $book = $this->findBook($id);
        $data = $request->safe()->only([
            'judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok',
        ]);

        if ($request->hasFile('cover')) {
            $this->deleteCover($book);
            $data = [...$data, ...$this->storeCover($request->file('cover'))];
        }

        $book->update($data);

        return response()->json($book);
    }

    // DELETE /api/books/{id} - hapus buku beserta cover (wajib login)
    public function destroy($id)
    {
        $book = $this->findBook($id);
        $this->deleteCover($book);
        $book->delete();

        return response()->json(['message' => 'Buku berhasil dihapus']);
    }

    // GET /api/books/{id}/cover - membuka cover
    public function cover($id): StreamedResponse
    {
        $book = $this->findBook($id);

        if (! $book->cover_path || ! Storage::disk('local')->exists($book->cover_path)) {
            abort(404, 'Cover tidak ditemukan');
        }

        return Storage::disk('local')->response($book->cover_path, $book->cover_name, [], 'inline');
    }

    private function storeCover(UploadedFile $file): array
    {
        return [
            'cover_path' => $file->store('covers', 'local'),
            'cover_name' => $file->getClientOriginalName(),
        ];
    }

    private function deleteCover(Book $book): void
    {
        if ($book->cover_path) {
            Storage::disk('local')->delete($book->cover_path);
        }
    }

    private function findBook($id): Book
    {
        $book = Book::find($id);

        if (! $book) {
            abort(404, 'Buku tidak ditemukan');
        }

        return $book;
    }
}
