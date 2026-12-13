<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestor de Archivos en la Nube')</title>
    <style>
        :root {
            --bg: #f4f6fb;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --danger: #dc2626;
            --danger-hover: #b91c1c;
            --success-bg: #ecfdf5;
            --success-border: #a7f3d0;
            --success-text: #065f46;
            --error-bg: #fef2f2;
            --error-border: #fecaca;
            --error-text: #991b1b;
            --radius: 12px;
            --shadow: 0 1px 3px rgba(15, 23, 42, 0.08), 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            min-height: 100vh;
        }

        header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .nav-container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0.9rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--text);
            text-decoration: none;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--primary);
            color: #fff;
            font-size: 1rem;
        }

        nav {
            display: flex;
            gap: 0.5rem;
        }

        .nav-link {
            text-decoration: none;
            color: var(--muted);
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.55rem 1rem;
            border-radius: 8px;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .nav-link:hover {
            background: #eff6ff;
            color: var(--primary);
        }

        .nav-link.active {
            background: var(--primary);
            color: #ffffff;
        }

        main {
            max-width: 1120px;
            margin: 2rem auto;
            padding: 0 1.5rem 3rem;
        }

        .page-header {
            margin-bottom: 1.5rem;
        }

        .page-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .page-header p {
            color: var(--muted);
            font-size: 0.95rem;
        }

        .alert {
            padding: 0.95rem 1.15rem;
            border-radius: 10px;
            margin-bottom: 1.25rem;
            font-size: 0.95rem;
            border: 1px solid transparent;
        }

        .alert-success {
            background: var(--success-bg);
            border-color: var(--success-border);
            color: var(--success-text);
        }

        .alert-error {
            background: var(--error-bg);
            border-color: var(--error-border);
            color: var(--error-text);
        }

        .alert ul {
            margin-left: 1.25rem;
            margin-top: 0.35rem;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .card h2 {
            font-size: 1.15rem;
            margin-bottom: 1rem;
        }

        .upload-form {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 1rem;
            align-items: end;
        }

        @media (max-width: 768px) {
            .upload-form {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        label {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text);
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 0.58rem 0.75rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.92rem;
            background: #fff;
            color: var(--text);
        }

        input[type="text"]:focus,
        input[type="file"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.6rem 1.05rem;
            border-radius: 8px;
            border: 1px solid transparent;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: var(--text);
            border-color: var(--border);
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .btn-danger {
            background: var(--danger);
            color: #fff;
        }

        .btn-danger:hover {
            background: var(--danger-hover);
        }

        .btn-sm {
            padding: 0.42rem 0.78rem;
            font-size: 0.84rem;
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 1.25rem;
        }

        .photo-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .photo-preview {
            width: 100%;
            height: 210px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .photo-body {
            padding: 1rem 1.1rem 1.1rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            flex: 1;
        }

        .item-title {
            font-size: 1.05rem;
            font-weight: 700;
            word-break: break-word;
        }

        .item-meta {
            font-size: 0.8rem;
            color: var(--muted);
        }

        .actions-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        details.replace-box {
            border-top: 1px solid var(--border);
            padding-top: 0.75rem;
        }

        details.replace-box summary {
            cursor: pointer;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--primary);
            user-select: none;
        }

        .replace-form {
            margin-top: 0.75rem;
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }

        .doc-list {
            display: flex;
            flex-direction: column;
            gap: 0.9rem;
        }

        .doc-item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 1.1rem 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .doc-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .doc-link {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
            color: var(--text);
            font-weight: 700;
            font-size: 1.02rem;
        }

        .doc-link:hover {
            color: var(--primary);
        }

        .pdf-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1.5rem;
            background: var(--surface);
            border: 1px dashed #cbd5e1;
            border-radius: var(--radius);
            color: var(--muted);
        }

        .hint {
            font-size: 0.8rem;
            color: var(--muted);
        }
    </style>
</head>
<body>
    <header>
        <div class="nav-container">
            <a href="{{ route('photos.index') }}" class="brand">
                <span class="brand-badge">☁</span>
                <span>NubeBox</span>
            </a>

            <nav aria-label="Navegación principal">
                <a href="{{ route('photos.index') }}" class="nav-link {{ request()->routeIs('photos.*') ? 'active' : '' }}">
                    Galería de Imágenes (/photos)
                </a>
                <a href="{{ route('docs.index') }}" class="nav-link {{ request()->routeIs('docs.*') ? 'active' : '' }}">
                    Documentos PDF (/docs)
                </a>
            </nav>
        </div>
    </header>

    <main>
        @if (session('success'))
            <div class="alert alert-success" role="status">
                <strong>Éxito:</strong> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">
                <strong>Error:</strong> {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Revisa los siguientes errores de validación:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
