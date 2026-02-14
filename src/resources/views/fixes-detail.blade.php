@extends('layouts.admin')

@section('css')
<link href="{{ asset('css/fixes-detail.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="detail-container">
    <div class="detail-header">
        <h1 class="detail-title">勤怠詳細</h1>
    </div>

    <div class="detail-card">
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

        <div class="detail-form">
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
                <div class="detail-value">
                    {{ \Carbon\Carbon::parse($attendanceRequest->requested_start_time)->format('H:i') }} 〜 {{ \Carbon\Carbon::parse($attendanceRequest->requested_end_time)->format('H:i') }}
                </div>
            </div>

            <div class="detail-item">
                <label class="detail-label">休憩</label>
                <div class="detail-value">
                    @if($restStart && $restEnd)
                        {{ $restStart }} 〜 {{ $restEnd }}
                    @endif
                </div>
            </div>

            <div class="detail-item">
                <label class="detail-label">休憩2</label>
                <div class="detail-value">
                    @if($restStart2 && $restEnd2)
                        {{ $restStart2 }} 〜 {{ $restEnd2 }}
                    @endif
                </div>
            </div>

            <div class="detail-item">
                <label class="detail-label">備考</label>
                <div class="detail-value">{{ $attendanceRequest->reason ?? '' }}</div>
            </div>

            @if($attendanceRequest->approval_status === \App\Models\AttendanceRequest::STATUS_PENDING)
            <div class="detail-actions">
                <form method="POST" action="{{ route('admin-fixes-approve', $attendanceRequest->id) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="approve-button">承認</button>
                </form>
            </div>
            @else
            <div class="detail-actions">
                <div class="approve-status">
                    @if($attendanceRequest->approval_status === \App\Models\AttendanceRequest::STATUS_APPROVED)
                        <span class="status-badge approved">承認済み</span>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
