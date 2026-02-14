@extends('layouts.admin')

@section('css')
<link href="{{ asset('css/admin-detail.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="detail-container">
    <div class="detail-header">
        <h1 class="detail-title">| 勤怠詳細</h1>
    </div>

    <div class="detail-card">
        <form method="POST" action="{{ route('admin-detail-update', ['id' => $attendance->id]) }}" class="detail-form">
            @csrf
            @method('PUT')
            
            @if ($errors->any())
                <div class="alert alert-error" style="padding: 15px; margin: 15px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div class="detail-item">
                <label class="detail-label">名前</label>
                <div class="detail-value">{{ $user->name }}</div>
            </div>

            <div class="detail-item">
                <label class="detail-label">日付</label>
                <div class="detail-value">{{ $attendance->date->format('Y年n月j日') }}</div>
            </div>

            <div class="detail-item">
                <label class="detail-label">出勤・退勤</label>
                <div class="time-input-group">
                    <input type="time" name="start_time" value="{{ $attendance->start_time ? \Carbon\Carbon::parse($attendance->start_time)->format('H:i') : '' }}" class="time-input">
                    <span class="time-separator">〜</span>
                    <input type="time" name="end_time" value="{{ $attendance->end_time ? \Carbon\Carbon::parse($attendance->end_time)->format('H:i') : '' }}" class="time-input">
                </div>
            </div>

            <div class="detail-item">
                <label class="detail-label">休憩</label>
                <div class="time-input-group">
                    <input type="time" name="rest_start_time" value="{{ isset($restTimes[0]['start']) ? $restTimes[0]['start'] : '' }}" class="time-input">
                    <span class="time-separator">〜</span>
                    <input type="time" name="rest_end_time" value="{{ isset($restTimes[0]['end']) ? $restTimes[0]['end'] : '' }}" class="time-input">
                </div>
            </div>

            <div class="detail-item">
                <label class="detail-label">休憩2</label>
                <div class="time-input-group">
                    <input type="time" name="rest2_start_time" value="{{ isset($restTimes[1]['start']) ? $restTimes[1]['start'] : '' }}" class="time-input">
                    <span class="time-separator">〜</span>
                    <input type="time" name="rest2_end_time" value="{{ isset($restTimes[1]['end']) ? $restTimes[1]['end'] : '' }}" class="time-input">
                </div>
            </div>

            <div class="detail-item">
                <label class="detail-label">備考</label>
                <textarea name="remarks" class="remarks-textarea" rows="4">{{ $attendance->detail ?? '' }}</textarea>
            </div>

            <div class="detail-actions">
                <button type="submit" class="update-button">修正</button>
            </div>
        </form>
    </div>
</div>
@endsection
