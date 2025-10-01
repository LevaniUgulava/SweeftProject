<?php

namespace App\Http\Interface;


interface IBookRepository
{
    function index($request);
    function create();
    function store($request);
    function edit($id);
    function update($request, $id);
    function destroy($id);
}
