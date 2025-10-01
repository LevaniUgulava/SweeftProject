@extends('app')

@section('content')
<h2 style="display: flex;justify-content: center;">📖 ახალი წიგნის დამატება</h2>
@include('books.form', [
'action' => route('book.store'),
'buttonText' => 'დამატება',
'authors' => $authors
])
@endsection