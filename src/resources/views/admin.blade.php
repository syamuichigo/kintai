@extends('layouts.admin')

@section('css')
<link href="{{ asset('css/admin.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="admin-login-container">
    <h1 class="admin-login-title">管理者ログイン</h1>
    <form class="admin-login-form" method="POST" action="{{ route('admin.login') }}">
        @csrf
        <div class="form-group">
            <label for="email" class="form-label">メールアドレス</label>
            <input type="email" id="email" name="email" class="form-input" required>
        </div>
        <div class="form-group">
            <label for="password" class="form-label">パスワード</label>
            <input type="password" id="password" name="password" class="form-input" required>
        </div>
        <button type="submit" class="login-button">管理者ログインする</button>
    </form>
</div>
@endsection
