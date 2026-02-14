<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>勤怠管理システム - 管理者</title>

    <link href="{{ asset('css/sanitize.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin-app.css') }}" rel="stylesheet">
    @yield('css')
</head>
<body>
    <header class="header">
        <div class="header-container">
            <div class="header-logo">
                <img src="{{ asset('storage/COACHTECHヘッダーロゴ.png') }}" alt="COACHTECH" class="logo-image">
            </div>
            @auth
            <nav class="header-nav">
                <a href="{{ route('admin-list') }}" class="nav-link">勤怠一覧</a>
                <a href="{{ route('staff') }}" class="nav-link">スタッフ一覧</a>
                <a href="{{ route('request.index') }}" class="nav-link">申請一覧</a>
                <form method="POST" action="{{ route('logout') }}" class="nav-link-form">
                    @csrf
                    <button type="submit" class="nav-link nav-link-button">ログアウト</button>
                </form>
            </nav>
            @endauth
        </div>
    </header>

    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success" style="padding: 15px; margin: 15px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error" style="padding: 15px; margin: 15px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px;">
                {{ session('error') }}
            </div>
        @endif
        @yield('content')
    </main>

</body>
</html>
