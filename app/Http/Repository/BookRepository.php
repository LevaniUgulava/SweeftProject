<?php

namespace App\Http\Repository;

use App\Http\Interface\IBookRepository;
use App\Models\Author;
use App\Models\Book;

class BookRepository implements IBookRepository
{
    public function index($request)
    {
        return Book::query()
            ->when($request->title, fn($q, $title) => $q->nameSearch($title))
            ->when($request->author, fn($q, $author) => $q->authorSearch($author))
            ->paginate(10);
    }
    public function create()
    {
        return Author::all();
    }
    public function store($request)
    {
        $book = Book::create([
            'name' => $request['name'],
            'released_year' => $request['released_year'],
            'status' => $request['status'],
        ]);

        $book->authors()->sync($request['authors']);

        return $book;
    }
    public function edit($id)
    {
        $book = Book::findorfail($id);
        $authors = Author::all();
        return [
            'book' => $book,
            'authors' => $authors
        ];
    }
    public function update($request, $id)
    {

        $book = Book::findOrFail($id);

        $book->update([
            'name' => $request['name'],
            'released_year' => $request['released_year'],
            'status' => $request['status'],
        ]);
        $book->authors()->sync($request['authors']);
        return $book;
    }
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->authors()->detach();
        $book->delete();

        return true;
    }
}
