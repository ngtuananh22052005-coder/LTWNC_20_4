<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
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
            max-width: 460px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            text-align: center;
        }
        .avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #667eea;
            margin-bottom: 16px;
        }
        .avatar-placeholder {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #fff;
            margin: 0 auto 16px;
        }
        h2 { font-size: 1.5rem; color: #222; margin-bottom: 6px; }
        .email { color: #888; font-size: 0.9rem; margin-bottom: 20px; }
        .info-box {
            background: #f8f9ff;
            border: 1px solid #e0e4ff;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 24px;
            text-align: left;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 0.95rem;
            border-bottom: 1px solid #eee;
        }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #666; font-weight: 500; }
        .info-value { color: #333; font-weight: 600; }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        .badge-google { background: #fce8e6; color: #d93025; }
        .badge-facebook { background: #e7f0fd; color: #1877f2; }
        .btn-logout {
            display: inline-block;
            padding: 11px 28px;
            background: #ef4444;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-logout:hover { background: #dc2626; }
        .welcome-text { color: #555; margin-bottom: 20px; font-size: 0.95rem; }
    </style>
</head>
<body>
<div class="card">
    {{-- Avatar --}}
    @if(auth()->user()->avatar)
        <img src="{{ auth()->user()->avatar }}" alt="Avatar" class="avatar">
    @else
        <div class="avatar-placeholder">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
    @endif

    <h2>{{ auth()->user()->name }}</h2>
    <p class="email">{{ auth()->user()->email }}</p>
    <p class="welcome-text">Đăng nhập thành công</p>

    <div class="info-box">
        <div class="info-row">
            <span class="info-label">Họ tên</span>
            <span class="info-value">{{ auth()->user()->name }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Mã sinh viên</span>
            <span class="info-value">
                {{ auth()->user()->student_id ?? 'Chưa cập nhật' }}
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Email</span>
            <span class="info-value">{{ auth()->user()->email }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Đăng nhập qua</span>
            <span class="info-value">
                <span class="badge badge-{{ auth()->user()->provider }}">
                    {{ ucfirst(auth()->user()->provider ?? 'N/A') }}
                </span>
            </span>
        </div>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout">Đăng xuất</button>
    </form>
</div>
</body>
</html>
