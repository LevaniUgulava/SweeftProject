@extends('app')

@section('content')

@php
$type = session('success') ? 'success' : (session('error') ? 'error' : 'info');
$message = session('success') ?? session('error') ?? null;
@endphp

@if($message)
<x-message :type="$type" :message="$message" id="flash-message" />
@endif

<h2 class="page-title">📖 ავტორების სია</h2>

<div class="top-bar">
    <a href="{{ route('author.create') }}" class="add-btn">ახალი ავტორი</a>

</div>

@if(auth()->check() && auth()->user()->hasRole('admin'))
<div class="table-wrapper">
    <table class="books-table">
        <thead>
            <tr>
                <th>ავტორები</th>

            </tr>
        </thead>
        <tbody>
            @foreach($authors as $author)
            <tr>
                <td>{{ $author->name }}</td>
            </tr>
            @endforeach

        </tbody>
    </table>
</div>
@else
<div class="empty-message">
    ადმინისტრატორით ავტორიზაცია აუცილებელია რათა მიიღოთ წვდომა ბიბლიოთეკაზე

</div>
@endif
@endsection