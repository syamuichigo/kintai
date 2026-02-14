@extends('layouts.app')

@section('css')
<link href="{{ asset('css/register.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="register-container">
    <h1 class="register-title">会員登録</h1>
    
    <form class="register-form" method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        
        <div class="form-group">
            <label for="name" class="form-label">名前</label>
            <input type="text" id="name" name="name" class="form-input" value="{{ old('name') }}" required autofocus>
            @error('name')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="email" class="form-label">メールアドレス</label>
            <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}" required>
            @error('email')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="password" class="form-label">パスワード（8文字以上）</label>
            <div class="password-wrapper">
                <input type="password" id="password" name="password" class="form-input" required minlength="8">
                <button type="button" class="password-toggle" onclick="togglePassword('password')">表示</button>
            </div>
            @error('password')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="password_confirmation" class="form-label">パスワード確認（8文字以上）</label>
            <div class="password-wrapper">
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" required minlength="8">
                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">表示</button>
            </div>
        </div>
        
        <button type="submit" class="register-button">登録する</button>
    </form>
    
    <div class="login-link-container">
        <a href="{{ route('login') }}" class="login-link">ログインはこちら</a>
    </div>
</div>

<script>
function togglePassword(id) {
    const input = document.getElementById(id);
    const button = input.nextElementSibling;
    if (input.type === 'password') {
        input.type = 'text';
        button.textContent = '非表示';
    } else {
        input.type = 'password';
        button.textContent = '表示';
    }
}
</script>
@endsection
