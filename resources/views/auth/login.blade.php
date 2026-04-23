<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Rice Ordering System</title>
    <style>
        body { margin:0; font-family:Arial,sans-serif; background:#f5f5f5; display:flex; align-items:center; justify-content:center; min-height:100vh; }
        .card { background:#fff; width:360px; border:1px solid #ddd; border-radius:6px; box-shadow:0 4px 10px rgba(0,0,0,.08); }
        .header { background:#2e7d32; color:#fff; padding:16px; border-radius:6px 6px 0 0; font-weight:bold; text-align:center; }
        .body { padding:18px; }
        label { font-size:12px; font-weight:bold; color:#555; display:block; margin-bottom:4px; }
        input { width:100%; padding:8px 10px; border:1px solid #ccc; border-radius:4px; margin-bottom:12px; box-sizing:border-box; }
        input:focus { outline:none; border-color:#2e7d32; }
        .error { color:#c62828; font-size:12px; margin-top:-8px; margin-bottom:8px; }
        .btn { width:100%; border:none; border-radius:4px; background:#2e7d32; color:#fff; padding:9px; font-weight:bold; cursor:pointer; }
        .remember { display:flex; align-items:center; gap:6px; margin-bottom:10px; font-size:12px; color:#666; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">Rice Ordering and Management System</div>
        <div class="body">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <label for="email">Username or Email</label>
                <input id="email" name="email" type="text" value="{{ old('email') }}" required autofocus autocomplete="username">
                @error('email') <div class="error">{{ $message }}</div> @enderror

                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
                @error('password') <div class="error">{{ $message }}</div> @enderror

                <div class="remember">
                    <input id="remember" name="remember" type="checkbox" style="width:auto;margin:0;">
                    <label for="remember" style="margin:0;font-weight:normal;">Remember me</label>
                </div>

                <button type="submit" class="btn">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
