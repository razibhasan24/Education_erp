@extends('admin.app')
@section('page-title', 'নোটিফিকেশন')
@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.notifications.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-paper-plane"></i> নতুন বার্তা পাঠান</a>
        <form action="{{ route('admin.notifications.read-all') }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-outline-secondary">সব পঠিত করুন</button></form>
    </div>
    <ul class="list-group list-group-flush">
    @forelse($notifications as $n)
        <li class="list-group-item d-flex justify-content-between {{ $n->read_at ? '' : 'bg-light font-weight-bold' }}">
            <div><i class="{{ $n->data['icon'] ?? 'fas fa-bell' }} mr-2"></i>{{ $n->data['title'] ?? '' }}<br><small class="text-muted font-weight-normal">{{ $n->data['message'] ?? '' }} · {{ $n->created_at->diffForHumans() }}</small></div>
            @unless($n->read_at)<form action="{{ route('admin.notifications.read', $n->id) }}" method="POST">@csrf<button class="btn btn-xs btn-outline-primary">পঠিত</button></form>@endunless
        </li>
    @empty
        <li class="list-group-item text-center text-muted">কোনো নোটিফিকেশন নেই</li>
    @endforelse
    </ul>
    <div class="card-footer">{{ $notifications->links() }}</div>
</div>
@endsection
