@extends('layouts.admin')

@section('css')
<link href="{{ asset('css/staff.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="staff-container">
    <div class="staff-header">
        <h1 class="staff-title">| スタッフ一覧</h1>
    </div>

    <div class="staff-table-container">
        <table class="staff-table">
            <thead>
                <tr>
                    <th>名前</th>
                    <th>メールアドレス</th>
                    <th>月次勤怠</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staffs as $staff)
                <tr>
                    <td>{{ $staff->name }}</td>
                    <td>{{ $staff->email }}</td>
                    <td><a href="{{ route('staff-detail', ['id' => $staff->id, 'month' => now()->format('Y-m')]) }}" class="detail-link">詳細</a></td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" style="text-align: center;">スタッフデータがありません</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
