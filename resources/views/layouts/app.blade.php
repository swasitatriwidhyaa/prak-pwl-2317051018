<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title ?? 'Laravel App' }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        /* Struktur dasar halaman */
        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            background-color: #ffffff; /* Putih polos */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: "Segoe UI", sans-serif;
        }

        /* Header tetap di atas */
        header {
            flex-shrink: 0;
            background-color: #4a5ed7;
            color: white;
            text-align: center;
            font-weight: bold;
            font-size: 1.8rem;
            padding: 1rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }

        /* Konten utama */
        main {
            flex: 1 0 auto;
            padding: 2rem;
            background-color: #ffffff; /* putih */
        }

        /* Footer tetap di bawah */
        footer {
            flex-shrink: 0;
        }

        .card-custom {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            padding: 2rem;
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
        }

        .title-gradient {
            color: #4a5ed7; /* ubah jadi biru solid, bukan gradient */
            font-weight: bold;
        }

        .btn-gradient {
            background-color: #4a5ed7;
            color: #fff;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-gradient:hover {
            background-color: #3a4ec7;
        }
    </style>
</head>
<body>
    <!-- Header -->
    @include('component.header')

    <!-- Konten utama -->
    <main>
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    @include('component.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
