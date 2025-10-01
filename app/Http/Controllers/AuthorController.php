<?php

namespace App\Http\Controllers;

use App\Http\Interface\IAuthorRepository;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    protected $authorRepository;
    public function __construct(IAuthorRepository $authorRepository)
    {
        $this->authorRepository = $authorRepository;
    }
    public function index()
    {
        $authors = $this->authorRepository->index();
        return view('authors.index')->with('authors', $authors);
    }
    public function create()
    {
        return view('authors.create');
    }
    public function store(Request $request)
    {
        try {
            $this->authorRepository->store($request);
            return redirect()->route('author.index')->with('success', 'ავტორი წარმატებით დაემატა');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'ავტორის დამატებისას მოხდა შეცდომა.');
        }
    }
}
