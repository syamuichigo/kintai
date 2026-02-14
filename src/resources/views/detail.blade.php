@extends('layouts.app')

@section('css')
<link href="{{ asset('css/detail.css') }}" rel="stylesheet">
@endsection

@section('content')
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
<div class="detail-container">
    <div class="detail-header">
        <h1 class="detail-title">| 勤怠詳細</h1>
    </div>

    <div class="detail-card">
        <form class="detail-form" method="POST" action="{{ route('attendance.update', $attendance->id) }}">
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

            @php
                $isPending = $attendanceRequest && $attendanceRequest->approval_status === \App\Models\AttendanceRequest::STATUS_PENDING;
            @endphp

            <div class="detail-item">
                <label class="detail-label">出勤・退勤</label>
                <div class="time-input-group">
                    <input type="time" name="start_time" class="time-input" value="{{ $startTime ? \Carbon\Carbon::parse($startTime)->format('H:i') : '' }}" required {{ $isPending ? 'disabled' : '' }}>
                    <span class="time-separator">〜</span>
                    <input type="time" name="end_time" class="time-input" value="{{ $endTime ? \Carbon\Carbon::parse($endTime)->format('H:i') : '' }}" required {{ $isPending ? 'disabled' : '' }}>
                </div>
            </div>

            <div class="detail-item">
                <label class="detail-label">休憩</label>
                <div class="time-input-group">
                    <input type="time" name="rest_start" class="time-input" value="{{ $restStart ?? '' }}" {{ $isPending ? 'disabled' : '' }}>
                    <span class="time-separator">〜</span>
                    <input type="time" name="rest_end" class="time-input" value="{{ $restEnd ?? '' }}" {{ $isPending ? 'disabled' : '' }}>
                </div>
            </div>

            <div class="detail-item">
                <label class="detail-label">休憩2</label>
                <div class="time-input-group">
                    <input type="time" name="rest_start2" class="time-input" value="{{ $restStart2 ?? '' }}" {{ $isPending ? 'disabled' : '' }}>
                    <span class="time-separator">〜</span>
                    <input type="time" name="rest_end2" class="time-input" value="{{ $restEnd2 ?? '' }}" {{ $isPending ? 'disabled' : '' }}>
                </div>
            </div>

            <div class="detail-item">
                <label class="detail-label">備考</label>
                <textarea name="remarks" class="remarks-textarea" rows="4" {{ $isPending ? 'disabled' : '' }}>{{ $remarks ?? '' }}</textarea>
            </div>

            <div class="detail-actions">
                @if($isPending)
                    <p class="pending-message">*承認待ちのため修正できません</p>
                @else
                    <button type="submit" class="update-button">修正</button>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection
