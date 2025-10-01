<?php

namespace App\Http\Interface;


interface IAuthorRepository
{
    function index();
    function store($request);
}
