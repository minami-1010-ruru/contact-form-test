<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>FashionablyLate - Register</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <header class="header">
        <h1>FashionablyLate</h1>
        <a href="/login" class="nav-btn">login</a>
    </header>

    <div class="container">
        <h2>Register</h2>
        
        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="name">お名前</label>
                <input type="text" name="name" id="name" placeholder="例: 山田 太郎" value="{{ old('name') }}">
                @error('name') <div class="error-message">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="email">メールアドレス</label>
                <input type="email" name="email" id="email" placeholder="例: test@example.com" value="{{ old('email') }}">
                @error('email') <div class="error-message">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password">パスワード</label>
                <input type="password" name="password" id="password" placeholder="例: coachtech1106">
                @error('password') <div class="error-message">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="submit-btn">登録</button>
        </form>
    </div>
</body>
</html>