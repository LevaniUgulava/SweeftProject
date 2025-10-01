<?php

namespace App\Http\Controllers;

use App\Enums\BookStatus;
use App\Http\Interface\IBookRepository;
use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class BookController extends Controller
{
    protected $bookRepository;

    public function __construct(IBookRepository $bookRepository)
    {
        $this->bookRepository = $bookRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $response = $this->bookRepository->index($request);
        return view('books.index')->with('books', $response);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $authors = $this->bookRepository->create();
        return view('books.create', compact('authors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BookRequest $request)
    {
        $data = $request->validated();

        try {
            $this->bookRepository->store($data);

            return redirect()->route('book.index')
                ->with('success', 'წიგნი წარმატებით დაემატა!');
        } catch (QueryException $e) {

            return redirect()->back()
                ->with('error', 'წიგნის დამატებისას მოხდა შეცდომა.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $response = $this->bookRepository->edit($id);
        $book = $response['book'];
        $authors = $response['authors'];

        return view('books.edit', compact('book', 'authors'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(BookRequest $request, $id)
    {
        $data = $request->validated();
        try {
            $this->bookRepository->update($data, $id);

            return redirect()->route('book.index')
                ->with('success', 'წიგნი წარმატებით განახლდა!');
        } catch (\Exception $e) {
            return redirect()->route('book.index')
                ->with('error', 'წიგნის წაშლა ვერ მოხერხდა');
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $this->bookRepository->destroy($id);
            return redirect()->route('book.index')
                ->with('success', 'წიგნი წარმატებით წაიშალა!');
        } catch (\Exception $e) {
            return redirect()->route('book.index')
                ->with('error', 'წიგნის წაშლა ვერ მოხერხდა');
        }
    }
}
