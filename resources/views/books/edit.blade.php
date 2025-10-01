@extends('app')

@section('content')
<h2 style="display: flex;justify-content: center;">✏️ წიგნის რედაქტირება</h2>
@include('books.form', [
'action' => route('book.update', $book->id),
'method' => 'PUT',
'buttonText' => 'განახლება',
'book' => $book,
'authors' => $authors
])
@endsection