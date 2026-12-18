<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreBookRequest;
use App\Http\Requests\Api\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        return response()->json(['data' => Book::query()->orderBy('judul')->get()->map(fn ($b) => $b->toPublicArray())]);
    }

    public function show(Book $book)
    {
        return response()->json(['data' => $book->toPublicArray()]);
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->safe()->except(['cover']);
        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('private/book-covers', 'local');
        }
        $book = Book::create($data);

        return response()->json(['data' => $book->toPublicArray()], 201);
    }

    public function update(UpdateBookRequest $request, Book $book)
    {
        $data = $request->safe()->except(['cover', 'remove_cover']);
        if ($request->boolean('remove_cover') && $book->cover_path) {
            Storage::disk('local')->delete($book->cover_path);
            $book->cover_path = null;
        }
        if ($request->hasFile('cover')) {
            if ($book->cover_path) {
                Storage::disk('local')->delete($book->cover_path);
            }
            $book->cover_path = $request->file('cover')->store('private/book-covers', 'local');
        }
        $book->fill($data)->save();

        return response()->json(['data' => $book->fresh()->toPublicArray()]);
    }

    public function destroy(Book $book)
    {
        if ($book->loans()->exists()) {
            return response()->json(['message' => 'Buku masih memiliki riwayat peminjaman.'], 409);
        }
        if ($book->cover_path) {
            Storage::disk('local')->delete($book->cover_path);
        }
        $book->delete();

        return response()->json(['message' => 'Buku dihapus.']);
    }

    public function cover(Book $book)
    {
        abort_unless($book->cover_path && Storage::disk('local')->exists($book->cover_path), 404);

        return response()->file(Storage::disk('local')->path($book->cover_path));
    }
}
