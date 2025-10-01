@extends('app')

@section('content')
<h2 style="display: flex;justify-content: center;">📖 ახალი ავტორის დამატება</h2>

<div class="form-container ">
    <form action="{{ route('author.store') }}" method="POST" class="book-form">
        @csrf

        <div class="form-group">
            <label for="name">დასახელება</label>
            <input type="text" id="name" name="name" placeholder="შეიყვანეთ წიგნის დასახელება" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="button submit">დამატება</button>
            <a href="{{ route('author.index') }}" class="cancel-btn">წაშლა</a>
        </div>
    </form>
</div>
@endsection