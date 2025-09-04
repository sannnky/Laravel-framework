<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengenal Laravel</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <section class="content">
        <header>
            <img src="{{ asset('images/Laravel.png') }}" alt="Logo Laravel">
            <h1>Mengenal Apa itu Laravel</h1>
            <nav class="navbar">
                <ul>
                    <li><a href="{{ url('/home') }}">Home</a></li>
                    <li><a href="{{ url('/laravel') }}">Laravel</a></li>
                </ul>
            </nav>
        </header>

        <article>
            <p>Laravel merupakan salah satu <strong>framework PHP modern</strong> yang dirancang untuk mempercepat proses pembuatan aplikasi web secara efisien dan elegan.</p>
        </article>

        <section>
            <h2>Fitur-Fitur Utama Laravel</h2>
            <ol>
                <li><strong>Arsitektur MVC</strong> — memisahkan logika, tampilan, dan data agar kode lebih terorganisir.</li>
                <li><strong>Sintaksis yang bersih</strong> — membuat pengembangan jadi lebih intuitif.</li>
                <li><strong>Sistem routing yang fleksibel</strong> — memudahkan pengaturan jalur URL ke controller.</li>
                <li><strong>ORM Eloquent</strong> — pengelolaan database lebih mudah tanpa SQL kompleks.</li>
                <li><strong>Fitur built-in lengkap</strong> — seperti login, middleware, Blade, dan lainnya.</li>
                <li><strong>Library dan package beragam</strong> — tersedia banyak tools siap pakai.</li>
                <li><strong>Komunitas aktif</strong> — mudah mendapatkan bantuan dan dokumentasi.</li>
            </ol>
        </section>

        <article>
            <p>Secara keseluruhan, Laravel adalah pilihan ideal untuk membuat aplikasi web PHP yang terstruktur, aman, dan scalable dengan lebih cepat.</p>
        </article>

    </section>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
