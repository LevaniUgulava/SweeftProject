<?php

namespace App\Http\Repository;

use App\Http\Interface\IAuthorRepository;
use App\Models\Author;

class AuthorRepository implements IAuthorRepository
{
    public function index()
    {
        return Author::all();
    }
    public function store($request)
    {
        Author::create([
            'name' => $request->name
        ]);
    }
}
