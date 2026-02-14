@extends('layouts.app')

@section('css')
<link href="{{ asset('css/index.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="attendance-container">
    @if($isWorking)
        @if($isResting)
            <div class="status-badge status-resting">休憩中</div>
        @else
            <div class="status-badge status-working">勤務中</div>
        @endif
    @else
        <div class="status-badge status-off">勤務外</div>
    @endif
    <div class="date-display" id="date">{{ $date }}({{ $dayOfWeek }})</div>
    <div class="time-display" id="time">{{ $time }}</div>
    <div class="attendance-form">
        @if($isWorking)
            @if($isResting)
                <form method="POST" action="{{ route('attendance.rest-end') }}" class="button-form">
                    @csrf
                    <button type="submit" class="rest-end-btn">休憩戻</button>
                </form>
            @else
                <form method="POST" action="{{ route('attendance.clock-out') }}" class="button-form">
                    @csrf
                    <button type="submit" class="clock-out-btn">退勤</button>
                </form>
                <form method="POST" action="{{ route('attendance.rest-start') }}" class="button-form">
                    @csrf
                    <button type="submit" class="rest-start-btn">休憩</button>
                </form>
            @endif
        @else
            @if($isClockedOut)
                <div class="thanks-message">お疲れさまでした</div>
            @else
                <form method="POST" action="{{ route('attendance.clock-in') }}" class="button-form">
                    @csrf
                    <button type="submit" class="clock-in-btn">出勤</button>
                </form>
            @endif
        @endif
    </div>
</div>
<script>
setInterval(()=>{
    const d=new Date();
    document.getElementById('date').textContent=`${d.getFullYear()}年${d.getMonth()+1}月${d.getDate()}日(${['日','月','火','水','木','金','土'][d.getDay()]})`;
    document.getElementById('time').textContent=`${String(d.getHours()).padStart(2,0)}:${String(d.getMinutes()).padStart(2,0)}`;
},1000);
</script>
@endsection
