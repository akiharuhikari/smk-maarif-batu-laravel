<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>SMK MAARIF BATU</title>

    <link rel="icon" href="{{ asset('images/logo.png') }}">

    <link rel="stylesheet"
        href="{{ asset('css/dashboard.css') }}">

</head>

<body>

    <div class="wrapper">

        <aside class="sidebar">

            <div class="logo">

                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo SMK MAARIF BATU"
                    class="school-logo">

                <h2>SMK MAARIF BATU</h2>

                <span class="school-subtitle">
                    Learning Adventure
                </span>

            </div>

            <ul class="menu">
                <li><a href="/admin">Dashboard</a></li>
                <li><a href="#">Guru</a></li>
                <li><a href="#">Siswa</a></li>
                <li><a href="#">Materi</a></li>
                <li><a href="#">Quiz</a></li>
                <li><a href="#">Ranking</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="logout-btn">
                            🚪 Logout
                        </button>
                    </form>
                </li>
            </ul>

        </aside>

        <main class="main-content">

            <header class="navbar">
                <div>
                    Selamat Datang,
                    <strong>{{ auth()->user()->name }}</strong>
                </div>
            </header>

            @yield('content')

        </main>

    </div>

</body>

</html>