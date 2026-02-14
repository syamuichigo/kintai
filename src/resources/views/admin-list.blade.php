@extends('layouts.admin')

@section('css')
<link href="{{ asset('css/admin-list.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="attendance-container">
    <div class="attendance-header">
        <h1 class="attendance-title">| {{ $today->format('Y年n月j日') }}の勤怠</h1>
    </div>

    <div class="date-navigation">
        <a href="{{ route('admin-list', ['date' => $prevDate->format('Y-m-d')]) }}" class="nav-button prev-day">←前日</a>
        <div class="date-display">
            <form method="GET" action="{{ route('admin-list') }}" class="date-picker-form">
                <label for="date-picker" class="calendar-icon-label">
                    <span class="calendar-icon">📅</span>
                    <input type="date" id="date-picker" name="date" value="{{ $today->format('Y-m-d') }}" class="date-picker-input" onchange="this.form.submit()">
                </label>
            </form>
            <span class="date-text">{{ $today->format('Y/m/d') }}</span>
        </div>
        <a href="{{ route('admin-list', ['date' => $nextDate->format('Y-m-d')]) }}" class="nav-button next-day">翌日→</a>
    </div>

    <div class="attendance-table-container">
        <table class="attendance-table">
            <thead>
                <tr>
                    <th>名前</th>
                    <th>出勤</th>
                    <th>退勤</th>
                    <th>休憩</th>
                    <th>合計</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $attendance)
                <tr>
                    <td>{{ $attendance['user_name'] }}</td>
                    <td>{{ $attendance['start_time'] }}</td>
                    <td>{{ $attendance['end_time'] }}</td>
                    <td>{{ $attendance['rest_time'] }}</td>
                    <td>{{ $attendance['total_time'] }}</td>
                    <td><a href="{{ route('admin-detail', ['id' => $attendance['id']]) }}" class="detail-link">詳細</a></td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center;">該当日の勤怠データがありません</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
