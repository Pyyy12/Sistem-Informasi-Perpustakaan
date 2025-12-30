<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); width: 350px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-primary { width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .alert-error { color: #a94442; background-color: #f2dede; border: 1px solid #ebccd1; padding: 10px; border-radius: 4px; margin-top: 5px; font-size: 0.9em; }
        .remember-me { display: flex; align-items: center; }
        .remember-me input { margin-right: 5px; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login Aplikasi</h2>

    @if(session('success'))
        <div style="color: green; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif
    
    <form method="POST" action="{{ route('login.post') }}"> 
        @csrf

        <div class="form-group">
            {{-- Label diubah menjadi NIP --}}
            <label for="id">NIP (Nomor Induk Pegawai)</label>
            {{-- Tipe input diubah ke 'text' dan name diubah ke 'id' --}}
            <input type="text" id="id" name="id" class="form-control @error('id') is-invalid @enderror" value="{{ old('id') }}" required autofocus placeholder="Masukkan NIP Anda">
            
            @error('id')
                <div class="alert-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Masukkan password">

            @error('password')
                <div class="alert-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group remember-me">
            <input type="checkbox" name="remember" id="remember">
            <label for="remember" style="font-weight: normal;">Ingat Saya</label>
        </div>

        <div class="form-group">
            <button type="submit" class="btn-primary">
                Login
            </button>
        </div>
    </form>
</div>

</body>
</html>