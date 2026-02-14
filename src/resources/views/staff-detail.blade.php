@extends('layouts.admin')

@section('css')
<link href="{{ asset('css/staff-detail.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="staff-detail-container">
    <div class="staff-detail-header">
        <h1 class="staff-detail-title">| {{ $user->name }}さんの勤怠</h1>
    </div>

    <div class="month-navigation">
        <a href="{{ route('staff-detail', ['id' => $user->id, 'month' => $prevMonth->format('Y-m')]) }}" class="nav-button prev-month">← 前月</a>
        <div class="month-display">
            <form method="GET" action="{{ route('staff-detail', ['id' => $user->id]) }}" class="date-picker-form">
                <label for="date-picker" class="calendar-icon-label">
                    <span class="calendar-icon">📅</span>
                    <input type="month" id="date-picker" name="month" value="{{ $currentMonth->format('Y-m') }}" class="date-picker-input" onchange="this.form.submit()">
                </label>
            </form>
            <span class="month-text">{{ $currentMonth->format('Y/m') }}</span>
        </div>
        <a href="{{ route('staff-detail', ['id' => $user->id, 'month' => $nextMonth->format('Y-m')]) }}" class="nav-button next-month">翌月 →</a>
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
                @foreach($daysData as $dayData)
                <tr>
                    <td>{{ $dayData['date'] }}({{ $dayData['day_name'] }})</td>
                    @if($dayData['attendance'])
                    <td>{{ $dayData['attendance']['start_time'] }}</td>
                    <td>{{ $dayData['attendance']['end_time'] }}</td>
                    <td>{{ $dayData['attendance']['rest_time'] }}</td>
                    <td>{{ $dayData['attendance']['total_time'] }}</td>
                    @else
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    @endif
                    <td>
                        @if($dayData['attendance'])
                            <a href="{{ route('admin-detail', ['id' => $dayData['attendance']['id']]) }}" class="detail-link">詳細</a>
                        @else
                            <span class="detail-link disabled">詳細</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer-actions">
        <a href="{{ route('staff-detail-export', ['id' => $user->id, 'month' => $currentMonth->format('Y-m')]) }}" class="csv-export-btn">CSV出力</a>
    </div>
</div>
@endsection
