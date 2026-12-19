<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan | {{ config('helpdesk.organization', 'Helpdesk IT') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            background-color: #ffffff;
            color: #0f172a;
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        .error-404-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.25rem;
        }

        .error-404-card {
            width: 100%;
            max-width: 580px;
            text-align: center;
        }

        .error-404-art {
            width: 100%;
            max-width: 370px;
            height: auto;
            display: block;
            margin: 0 auto 1.25rem;
            mix-blend-mode: multiply;
            user-select: none;
        }

        .error-404-title {
            margin: 0 0 0.75rem;
            font-size: clamp(1.35rem, 2.7vw, 1.72rem);
            font-weight: 800;
            line-height: 1.3;
            letter-spacing: -0.02em;
            color: #151c2c;
        }

        .error-404-desc {
            margin: 0 auto 2rem;
            max-width: 460px;
            font-size: 0.98rem;
            line-height: 1.65;
            color: #64748b;
        }

        .error-404-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.85rem 1.9rem;
            border-radius: 10px;
            background-color: #1d39cc;
            color: #ffffff;
            font-size: 0.92rem;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(29, 57, 204, 0.2);
            transition: background-color 0.16s ease, transform 0.16s ease, box-shadow 0.16s ease;
        }

        .error-404-btn:hover {
            background-color: #162da6;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(29, 57, 204, 0.28);
        }

        .error-404-btn:active {
            transform: translateY(0);
        }

        .error-404-btn:focus-visible {
            outline: 3px solid #2563eb;
            outline-offset: 3px;
        }

        @media (max-width: 575.98px) {
            .error-404-art {
                max-width: 290px;
                margin-bottom: 1rem;
            }

            .error-404-desc {
                font-size: 0.9rem;
                margin-bottom: 1.65rem;
            }
        }
    </style>
</head>
<body>
    <main class="error-404-wrap" role="main">
        <div class="error-404-card">
            <img src="{{ asset('images/404-ufo.jpg') }}"
                 alt="Ilustrasi 404 Halaman Tidak Ditemukan"
                 class="error-404-art"
                 decoding="async">
            <h1 class="error-404-title">Uppss!!! Alamat yang Anda tuju tidak ditemukan</h1>
            <p class="error-404-desc">
                Mohon periksa kembali URL yang Anda ketikkan atau mohon hubungi administrator.
            </p>
            <a href="{{ url('/') }}" class="error-404-btn">Kembali ke Beranda</a>
        </div>
    </main>
</body>
</html>
