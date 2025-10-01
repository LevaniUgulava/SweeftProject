@extends('app')

@section('content')

@php
$type = session('success') ? 'success' : (session('error') ? 'error' : 'info');
$message = session('success') ?? session('error') ?? null;
@endphp

@if($message)
<x-message :type="$type" :message="$message" id="flash-message" />
@endif

<h2 class="page-title">📖 წიგნების სია</h2>

<div class="top-bar">
    <form method="GET" action="{{ route('book.index') }}" class="filter-form">
        <input type="text" name="title" placeholder="დასახელება">
        <input type="text" name="author" placeholder="ავტორი">
        <button type="submit">ფილტრი</button>
    </form>

    <a href="{{ route('book.create') }}" class="add-btn">➕ ახალი წიგნი</a>
</div>

@if(auth()->check() && auth()->user()->hasRole('admin'))
<div class="table-wrapper">
    <table class="books-table">
        <thead>
            <tr>
                <th>დასახელება</th>
                <th>ავტორი(ები)</th>
                <th>წელი</th>
                <th>სტატუსი</th>
                <th>მოქმედება</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>{{ $book->name }}</td>
                <td>
                    @foreach($book->authors as $author)
                    {{ $author->name }}<br>
                    @endforeach
                </td>
                <td>{{ $book->released_year }}</td>
                <td>
                    <span class="status {{ $book->status === App\Enums\BookStatus::Available ? 'available' : 'not-available' }}">
                        {{ $book->status->value }}
                    </span>

                </td>
                <td>
                    <a href="{{route('book.edit',$book->id)}}" class="edit-btn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="currentcolor">
                            <path d="M200-200h57l391-391-57-57-391 391v57Zm-80 80v-170l528-527q12-11 26.5-17t30.5-6q16 0 31 6t26 18l55 56q12 11 17.5 26t5.5 30q0 16-5.5 30.5T817-647L290-120H120Zm640-584-56-56 56 56Zm-141 85-28-29 57 57-29-28Z" />
                        </svg></a>
                    <form action="{{ route('book.destroy', $book->id) }}" method="POST" style="display:inline" onsubmit="return confirm('გსურთ მართლაც წაშალოთ ეს წიგნი?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="red">
                                <path d="M280-120q-33 0-56.5-23.5T200-200v-520h-40v-80h200v-40h240v40h200v80h-40v520q0 33-23.5 56.5T680-120H280Zm400-600H280v520h400v-520ZM360-280h80v-360h-80v360Zm160 0h80v-360h-80v360ZM280-720v520-520Z" />
                            </svg>
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach

        </tbody>
    </table>
    @if ($books->hasPages())
    <div class="pagination">
        @if (!$books->onFirstPage())
        <a href="{{ $books->previousPageUrl() }}">← წინა</a>
        @endif

        @for ($i = 1; $i <= $books->lastPage(); $i++)
            @if ($i == $books->currentPage())
            <span class="current">{{ $i }}</span>
            @else
            <a href="{{ $books->url($i) }}">{{ $i }}</a>
            @endif
            @endfor

            @if ($books->hasMorePages())
            <a href="{{ $books->nextPageUrl() }}">შემდეგ →</a>
            @endif
    </div>
    @endif

</div>
@else
<div class="empty-message">
    ადმინისტრატორით ავტორიზაცია აუცილებელია რათა მიიღოთ წვდომა ბიბლიოთეკაზე

</div>
@endif
@endsection