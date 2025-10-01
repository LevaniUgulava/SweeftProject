<!-- resources/views/books/_form.blade.php -->
<div class="form-container ">
    <form action="{{ $action }}" method="POST" class="book-form">
        @csrf
        @if($method ?? false)
        @method($method)
        @endif

        <div class="form-group">
            <label for="name">დასახელება</label>
            <input type="text" id="name" name="name" value="{{ $book->name ?? '' }}" placeholder="შეიყვანეთ წიგნის დასახელება" required>
        </div>

        <div class="form-group">
            <label for="authors">ავტორ(ები)</label>
            <select id="authors" name="authors[]" multiple required>
                @foreach($authors as $author)
                <option value="{{ $author->id }}"
                    {{ isset($book) && $book->authors->contains($author->id) ? 'selected' : '' }}>
                    {{ $author->name }}
                </option>
                @endforeach
            </select>
            <small>Ctrl (Cmd) + Click მრავალ ავტორზე არჩევისთვის</small>
        </div>

        <div class="form-group">
            <label for="released_year">გამოშვების წელი</label>
            <input type="number" id="released_year" name="released_year" value="{{ $book->released_year ?? '' }}" min="1500" max="{{ date('Y') }}" required>
        </div>

        <div class="form-group">
            <label for="status">სტატუსი</label>
            <select id="status" name="status" required>
                @foreach(App\Enums\BookStatus::cases() as $status)
                <option value="{{ $status->value }}"
                    {{ old('status', $book->status->value ?? '') === $status->value ? 'selected' : '' }}>
                    {{ $status->value }}
                </option>
                @endforeach

            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="button submit">{{ $buttonText }}</button>
            <a href="{{ route('book.index') }}" class="cancel-btn">წაშლა</a>
        </div>
    </form>
</div>