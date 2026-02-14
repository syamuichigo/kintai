@extends('layouts.app')

@section('css')
<link href="{{ asset('css/mail.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="mail-content-wrapper">
    @if(session('status'))
        <div class="alert alert-success" style="padding: 15px; margin: 15px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px;">
            {{ session('status') }}
        </div>
    @endif
    
    <div class="description">
        <p>登録していただいたメールアドレスに認証メールを送付しました。</p>
        <p>メール認証を完了してください。</p>
    </div>
    
    <a href="{{ env('MAILTRAP_URL', 'https://mailtrap.io/inboxes') }}" target="_blank" class="auth-button">認証はこちらから</a>
    
    <form method="POST" action="{{ route('verification.send') }}" class="resend-form">
        @csrf
        <button type="submit" class="resend-link">認証メールを再送する</button>
    </form>
</div>
@endsection
