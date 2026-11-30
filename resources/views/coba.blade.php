<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $app['name'] }} — coba di browser</title>
    <style>
        :root { --bg:#eef0f3; --ink:#16202c; --muted:#5b6675; --brand:#e2552b; --frame:#11161c; }
        @media (prefers-color-scheme: dark) { :root { --bg:#0b0f14; --ink:#e8edf3; --muted:#9aa6b4; --brand:#ff7a4d; --frame:#000; } }
        * { box-sizing:border-box; }
        html, body { margin:0; height:100%; }
        body { background:var(--bg); color:var(--ink); font:15px/1.5 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; display:flex; gap:40px; align-items:center; justify-content:center; padding:24px 16px; }
        .phone { width:390px; height:min(844px, calc(100vh - 48px)); border:12px solid var(--frame); border-radius:44px; overflow:hidden; background:#fff; flex:none; box-shadow:0 20px 60px rgba(0,0,0,.25); }
        .phone iframe { width:100%; height:100%; border:0; display:block; }
        .side { max-width:300px; }
        .side h1 { font-size:22px; margin:0 0 8px; }
        .side p { color:var(--muted); margin:0 0 14px; }
        .side code { font-family:ui-monospace,Consolas,monospace; font-size:13.5px; }
        .side a { color:var(--brand); font-weight:600; text-decoration:none; }
        .acc { margin:0 0 16px; padding:0; list-style:none; }
        @media (max-width: 760px) {
            body { padding:0; display:block; }
            .side { display:none; }
            .phone { width:100%; height:100vh; border:0; border-radius:0; box-shadow:none; }
        }
    </style>
</head>
<body>
    <div class="phone"><iframe src="{{ asset($app['path']) }}/" title="{{ $app['name'] }}"></iframe></div>
    <div class="side">
        <h1>{{ $app['name'] }}</h1>
        <p>Versi web dari app Android, untuk mencoba tanpa memasang APK. Siaran live dan notifikasi hanya ada di APK.</p>
        <p><b>Akun demo</b> (sandi <code>password</code>)</p>
        <ul class="acc">
            @foreach ($app['accounts'] as $email)
                <li><code>{{ $email }}</code></li>
            @endforeach
        </ul>
        <p><a href="{{ url($app['other_url']) }}">Buka {{ $app['other_name'] }} →</a></p>
        <p><a href="{{ url('/') }}">← Kembali ke halaman demo</a></p>
    </div>
</body>
</html>
