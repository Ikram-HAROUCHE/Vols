<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion Compagnies & Vols')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #16081e;
            --bg-card: #240c33;
            --accent-purple: #a544ad;
            --accent-deep: #64088f;
            --accent-rose: #efd3d7;
            --text-soft: #e6d5ec;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: radial-gradient(circle at top right, #3b0e52 0%, var(--bg-dark) 55%, #0e0514 100%);
            color: var(--text-soft);
        }

        .navbar-custom {
            background: rgba(36, 12, 51, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(239, 211, 215, 0.14);
        }

        .navbar-brand {
            color: var(--accent-rose) !important;
            font-weight: 700;
            letter-spacing: 0.4px;
        }

        .card-glass {
            background: rgba(36, 12, 51, 0.9);
            border: 1px solid rgba(239, 211, 215, 0.16);
            border-radius: 16px;
            box-shadow: 0 14px 35px rgba(0, 0, 0, 0.45);
            color: var(--text-soft);
        }

        .card-header-custom {
            background: linear-gradient(135deg, var(--accent-deep), var(--accent-purple));
            color: #fff;
            border-bottom: 1px solid rgba(239, 211, 215, 0.2);
            border-radius: 16px 16px 0 0 !important;
            padding: 1rem 1.25rem;
        }

        .form-control, .form-select {
            background-color: #190724;
            border: 1px solid rgba(239, 211, 215, 0.22);
            color: #fff;
            border-radius: 10px;
            padding: 0.65rem 0.85rem;
        }

        .form-control:focus, .form-select:focus {
            background-color: #1f092c;
            border-color: #d580df;
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(165, 68, 173, 0.28);
        }

        .form-label {
            color: var(--accent-rose);
            font-weight: 500;
        }

        .btn-accent {
            background: linear-gradient(135deg, var(--accent-purple), var(--accent-deep));
            border: none;
            color: #fff;
            border-radius: 10px;
            font-weight: 600;
            padding: 0.55rem 1.1rem;
        }

        .btn-accent:hover {
            opacity: 0.92;
            color: #fff;
        }

        .btn-outline-rose {
            border: 1px solid rgba(239, 211, 215, 0.45);
            color: var(--accent-rose);
            border-radius: 10px;
        }

        .btn-outline-rose:hover {
            background-color: rgba(239, 211, 215, 0.14);
            color: #fff;
        }

        .table-custom {
            --bs-table-bg: transparent;
            --bs-table-color: var(--text-soft);
            --bs-table-border-color: rgba(239, 211, 215, 0.14);
            --bs-table-striped-bg: rgba(165, 68, 173, 0.08);
            --bs-table-striped-color: #fff;
            --bs-table-hover-bg: rgba(165, 68, 173, 0.16);
            --bs-table-hover-color: #fff;
        }

        .table-custom thead th {
            background-color: rgba(100, 8, 143, 0.45);
            color: var(--accent-rose);
            font-weight: 600;
            border-bottom-width: 1px;
        }

        .badge-soft {
            background-color: rgba(165, 68, 173, 0.25);
            color: var(--accent-rose);
            border: 1px solid rgba(239, 211, 215, 0.25);
            padding: 0.4em 0.65em;
            border-radius: 8px;
        }

        footer {
            margin-top: auto;
            border-top: 1px solid rgba(239, 211, 215, 0.12);
            color: rgba(230, 213, 236, 0.65);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4 py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('vols.index') }}">
                <i class="bi bi-airplane-engines-fill"></i>
                <span>AeroGestion</span>
            </a>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-rose btn-sm" href="{{ route('compagnies.index') }}">
                    <i class="bi bi-building me-1"></i>Compagnies
                </a>
                <a class="btn btn-outline-rose btn-sm" href="{{ route('vols.index') }}">
                    <i class="bi bi-airplane me-1"></i>Vols
                </a>
                <a class="btn btn-accent btn-sm" href="{{ route('compagnies.create') }}">
                    <i class="bi bi-plus-lg me-1"></i>Compagnie
                </a>
                <a class="btn btn-accent btn-sm" href="{{ route('vols.create') }}">
                    <i class="bi bi-plus-lg me-1"></i>Vol
                </a>
            </div>
        </div>
    </nav>

    <main class="container pb-4">
        @yield('content')
    </main>

    <footer class="py-3 text-center small">
        <div class="container">
            Laravel CRUD Relationnel • CompagnieAerienne (1) — (0..*) Vol
        </div>
    </footer>
</body>
</html>
