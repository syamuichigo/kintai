@extends('layouts.app')

@section('css')
<link href="{{ asset('css/fixes.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="request-container">
    <div class="request-header">
        <h1 class="request-title">| 申請一覧</h1>
    </div>

    <div class="tab-navigation">
        <a href="{{ route('request.index', ['status' => 'pending']) }}" class="tab-link {{ $activeTab === 'pending' ? 'active' : '' }}">承認待ち</a>
        <a href="{{ route('request.index', ['status' => 'approved']) }}" class="tab-link {{ $activeTab === 'approved' ? 'active' : '' }}">承認済み</a>
    </div>

    <div class="request-table-container">
        <table class="request-table">
            <thead>
                <tr>
                    <th>状態</th>
                    <th>名前</th>
                    <th>対象日時</th>
                    <th>申請理由</th>
                    <th>申請日時</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @if($activeTab === 'pending')
                    @forelse($pendingRequests as $request)
                    <tr>
                        <td>{{ $request->approval_status == 0 ? '承認待ち' : ($request->approval_status == 1 ? '承認済み' : '-') }}</td>
                        <td>{{ $request->user ? $request->user->name : '-' }}</td>
                        <td>{{ $request->attendance && $request->attendance->date ? $request->attendance->date->format('Y/m/d') : '-' }}</td>
                        <td>{{ $request->reason ?? '-' }}</td>
                        <td>{{ $request->created_at ? $request->created_at->format('Y/m/d') : '-' }}</td>
                        <td><a href="{{ route('request.detail', $request->id) }}" class="detail-link">詳細</a></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 20px;">承認待ちの申請データがありません</td>
                    </tr>
                    @endforelse
                @else
                    @forelse($approvedRequests as $request)
                    <tr>
                        <td>{{ $request->approval_status == 0 ? '承認待ち' : ($request->approval_status == 1 ? '承認済み' : '-') }}</td>
                        <td>{{ $request->user ? $request->user->name : '-' }}</td>
                        <td>{{ $request->attendance && $request->attendance->date ? $request->attendance->date->format('Y/m/d') : '-' }}</td>
                        <td>{{ $request->reason ?? '-' }}</td>
                        <td>{{ $request->created_at ? $request->created_at->format('Y/m/d') : '-' }}</td>
                        <td><a href="{{ route('request.detail', $request->id) }}" class="detail-link">詳細</a></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 20px;">承認済みの申請データがありません</td>
                    </tr>
                    @endforelse
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
