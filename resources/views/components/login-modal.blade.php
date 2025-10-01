@props(['id' => 'login-modal', 'show' => false])

<div id="{{ $id }}" class="login-modal {{ $show ? 'show' : '' }}">
    <div class="login-modal-content">
        <button id="close-login-modal" class="close-btn">&times;</button>
        <h2>შესვლა</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="email" name="email" placeholder="ელ. ფოსტა" required>
            <input type="password" name="password" placeholder="პაროლი" required>
            <button type="submit">შესვლა</button>
        </form>
    </div>
</div>