<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>ბიბლიოთეკა</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/books.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bookForm.css') }}">

    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }

        main {
            flex: 1;
        }

        footer {
            text-align: center;
            padding: 1rem;
            background-color: #f3f3f3;
        }
    </style>

</head>

<body>

    <x-header />

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} ბიბლიოთეკა</p>
    </footer>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const msg = document.getElementById('flash-message');
            if (msg) {
                msg.classList.add('show');
                setTimeout(() => msg.classList.remove('show'), 3000);
            }
        });
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('login-modal');
            const openBtn = document.getElementById('login-btn');
            const closeBtn = document.getElementById('close-login-modal');

            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('login') && modal) {
                modal.classList.add('show');
            }

            if (openBtn && modal) {
                openBtn.addEventListener('click', e => {
                    e.preventDefault();
                    modal.classList.add('show');
                });
            }

            if (closeBtn && modal) {
                closeBtn.addEventListener('click', () => modal.classList.remove('show'));
            }
        });
    </script>
</body>

</html>