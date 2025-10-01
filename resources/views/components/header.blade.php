<div>
    <header>
        <div class="container">
            <h1>📚 ბიბლიოთეკა</h1>
            <nav>
                <a href="{{ route('book.index') }}" class="{{ request()->routeIs('book.*') ? 'active' : '' }}">წიგნები</a>
                <a href="{{route('author.index')}}" class="{{ request()->routeIs('author.*') ? 'active' : '' }}">ავტორები</a>

                @if(auth()->check())
                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    {{ auth()->user()->name }} (გასვლა)
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                @else
                <a href="#" id="login-btn">შესვლა</a>
                @endif
            </nav>
        </div>
    </header>

    <x-login-modal :show="request()->query('login') ? true : false" />

</div>

<link rel="stylesheet" href="{{ asset('css/loginModal.css') }}">