<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengenalan Framework Web</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="wrapper">
        <header>
            <h1>Apa Itu Framework Web?</h1>
            <nav class="navbar">
                <ul>
                    <li><a href="{{ url('/home') }}">Home</a></li>
                    <li><a href="{{ url('/laravel') }}">Laravel</a></li>
                </ul>
            </nav>
        </header>


        <section>
            <p>Framework web adalah <strong>kerangka kerja</strong> developer untuk membangun situs atau aplikasi web dengan lebih cepat dan terorganisir. Seperti menggunakan cetakan agar tidak perlu membuat semuanya dari awal.</p>
        </section>

        <section>
            <h2>Manfaat Framework Web</h2>
            <ol>
                <li><strong>Proses development lebih cepat</strong> — sudah tersedia fitur seperti routing, session, dan database.</li>
                <li><strong>Struktur kode lebih rapi</strong> — memudahkan debugging dan pengembangan jangka panjang.</li>
                <li><strong>Lebih aman</strong> — fitur keamanan bawaan terhadap serangan seperti XSS atau SQL Injection.</li>
                <li><strong>Mudah untuk tim</strong> — penulisan kode mengikuti standar yang konsisten.</li>
            </ol>
        </section>

        <section>
            <h2>Beberapa Framework Terkenal</h2>
            <ul>
                <li>Laravel - PHP</li>
                <li>Django - Python</li>
                <li>Express - Node.js</li>
                <li>Spring Boot - Java</li>
                <li>React - Frontend JS</li>
            </ul>
        </section>

    </main>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
