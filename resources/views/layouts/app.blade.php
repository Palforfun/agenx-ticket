<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Agen X Ticket') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: #070b16;
            color:#f8fafc;
        }

        body.light-mode{
            background:#f8fafc;
            color:#111827;
        }

        body.light-mode .glass-card{
            background:white;
            border:1px solid #e5e7eb;
        }

        body.light-mode .navbar-lux{
            background:white;
        }

        body.light-mode .nav-link{
            color:#111827 !important;
        }

        body.light-mode .btn-dark-lux{
            background:#111827;
            color:white;
        }
        html {
        scroll-behavior: smooth;
        }
        :root {
            text-transform: uppercase;
            letter-spacing: .14em;
        }

        .hero-title {
            font-size: clamp(2.2rem, 5vw, 4.2rem);
            line-height: 1.05;
            font-weight: 900;
            margin: 18px 0 14px;
        }

        .hero-title .gold {
            color: var(--gold-soft);
        }

        .hero-desc {
            color: var(--muted);
            font-size: 1.02rem;
            line-height: 1.9;
            max-width: 640px;
        }

        .hero-art {
            min-height: 420px;
            padding: 28px;
            position: relative;
            overflow: hidden;
        }

        .orb {
            position: absolute;
            border-radius: 999px;
            filter: blur(10px);
        }

        .orb-1 {
            width: 200px; height: 200px;
            background: rgba(124,92,255,.24);
            top: -30px; right: -40px;
        }
        .orb-2 {
            padding: 14px 24px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--gold-soft), var(--gold));
            box-shadow: 0 14px 30px rgba(212,175,55,.25);
            transition: .25s ease;
        }

        .navbar-lux {
    background: rgba(7,11,22,.72);
    backdrop-filter: blur(18px);
    border-bottom: 1px solid rgba(255,255,255,.10);
    box-shadow: 0 10px 30px rgba(0,0,0,.18);
}

.navbar-brand {
    font-weight: 900;
    letter-spacing: .06em;
    color: #f8fafc !important;
}

.brand-gold {
    color: #d4af37;
}

.nav-link {
    color: rgba(248,250,252,.88) !important;
    font-weight: 500;
}

.nav-link:hover {
    color: #f3d27a !important;
}

.btn-dark-lux {
    padding: 12px 22px;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,.10);
    color: #f8fafc;
    font-weight: 700;
    background: rgba(255,255,255,.05);
}

.btn-dark-lux:hover {
    color: #f3d27a;
    background: rgba(255,255,255,.08);
}

        .ticket-shell {
            overflow: hidden;
            border-radius: 30px;
            border: 1px solid rgba(212,175,55,.24);
            background: linear-gradient(135deg, rgba(255,255,255,.10), rgba(255,255,255,.03));
            box-shadow: var(--shadow-xl);
        }

        .ticket-top {
            padding: 28px 30px;
            background: linear-gradient(135deg, rgba(124,92,255,.24), rgba(212,175,55,.14));
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .ticket-body {
            padding: 30px;
        }

        .ticket-code {
            font-size: 1.15rem;
            font-weight: 900;
            letter-spacing: .24em;
            color: var(--gold-soft);
        }
        
            letter-spacing: .04em;
        }

        .badge-success-lux {
            background: rgba(34,197,94,.16);
            color: #86efac;
        }

        .badge-warning-lux {
            background: rgba(250,204,21,.14);
            color: #fde68a;
        }

        .alert {
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,.10);
        }

        @media (max-width: 768px) {
            .ticket-grid {
                grid-template-columns: 1fr;
            }
            .section-card,
            .hero-art {
                padding: 24px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-lux">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            AGEN <span class="brand-gold">X</span> TICKET
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

    <li class="nav-item">
        <a class="nav-link" href="{{ url('/') }}">Home</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="#event-info">Event</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="#booking-form">Tickets</a>
    </li>

    @guest
        <li class="nav-item">
            <a href="{{ route('login') }}" class="btn btn-dark-lux">
                Staff Login
            </a>
        </li>
        <li class="nav-item">
        <button id="themeToggle" class="btn btn-dark-lux">
            🌙
        </button>
    </li>
    @else

        <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link">
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-dark-lux">
                    Logout
                </button>
            </form>
</li>

    @endguest

</ul>
        </div>
    </div>
</nav>

    <main class="page-wrap">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
            <script>

        const toggle = document.getElementById('themeToggle');

        function setTheme(theme){

            if(theme === "light"){
                document.body.classList.add("light-mode");
                toggle.innerHTML = "☀️";
            }else{
                document.body.classList.remove("light-mode");
                toggle.innerHTML = "🌙";
            }

            localStorage.setItem("theme", theme);
        }

        toggle.addEventListener("click", () => {

            if(document.body.classList.contains("light-mode")){
                setTheme("dark");
            }else{
                setTheme("light");
            }

        });

        const savedTheme = localStorage.getItem("theme") || "dark";
        setTheme(savedTheme);

        </script>
</body>
</html>