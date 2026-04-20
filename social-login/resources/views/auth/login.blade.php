<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 40px 36px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            text-align: center;
        }
        h1 { font-size: 1.8rem; color: #333; margin-bottom: 8px; }
        p.subtitle { color: #888; margin-bottom: 28px; font-size: 0.95rem; }
        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 13px 20px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: opacity 0.2s, transform 0.1s;
            margin-bottom: 14px;
        }
        .btn:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-google { background: #fff; color: #444; border: 2px solid #ddd; }
        .btn-facebook { background: #1877f2; color: #fff; }
        .btn img { width: 22px; height: 22px; }
        .error {
            background: #fee2e2;
            color: #dc2626;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
<div class="card">
    <h1>Chào mừng</h1>
    <p class="subtitle">Đăng nhập để tiếp tục</p>

    @if ($errors->has('social'))
        <div class="error">{{ $errors->first('social') }}</div>
    @endif

    <a href="{{ route('social.redirect', 'google') }}" class="btn btn-google">
        <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google">
        Đăng nhập với Google
    </a>

    <a href="{{ route('social.redirect', 'facebook') }}" class="btn btn-facebook">
        <img src="https://www.svgrepo.com/show/475647/facebook-color.svg" alt="Facebook">
        Đăng nhập với Facebook
    </a>
</div>
</body>
</html>
