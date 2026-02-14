@extends('layouts.app')

@section('css')
<link href="{{ asset('css/list.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="attendance-list-container">
    <div class="attendance-header">
        <h1 class="attendance-title">| 勤怠一覧</h1>
    </div>

    <div class="month-navigation">
        <a href="{{ route('attendance.list', ['year' => $prevMonth->year, 'month' => $prevMonth->month]) }}" class="nav-button prev-month">←前月</a>
        <div class="month-display">
            <form method="GET" action="{{ route('attendance.list') }}" class="date-picker-form">
                <label for="date-picker" class="calendar-icon-label">
                    <span class="calendar-icon">📅</span>
                    <input type="month" id="date-picker" name="date" value="{{ $currentMonth->format('Y-m') }}" class="date-picker-input" onchange="this.form.submit()">
                </label>
            </form>
            <span class="month-text">{{ $currentMonth->format('Y/m') }}</span>
        </div>
        <a href="{{ route('attendance.list', ['year' => $nextMonth->year, 'month' => $nextMonth->month]) }}" class="nav-button next-month">翌月→</a>
    </div>

    <div class="attendance-table-container">
        <table class="attendance-table">
            <thead>
                <tr>
                    <th>日付</th>
                    <th>出勤</th>
                    <th>退勤</th>
                    <th>休憩</th>
                    <th>合計</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendanceList as $attendance)
                <tr class="{{ empty($attendance['start_time']) ? 'empty-row' : '' }}">
                    <td>{{ $attendance['date'] }}</td>
                    <td>{{ $attendance['start_time'] ?? '' }}</td>
                    <td>{{ $attendance['end_time'] ?? '' }}</td>
                    <td>{{ $attendance['rest_time'] ?? '' }}</td>
                    <td>{{ $attendance['total_time'] ?? '' }}</td>
                    <td>
                        @if($attendance['attendance_id'])
                            <a href="{{ route('attendance.detail', $attendance['attendance_id']) }}" class="detail-link">詳細</a>
                        @else
                            <span class="detail-link-disabled">詳細</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
