@extends('admin.app')
@section('page-title', 'পরিবর্তনের ইতিহাস')

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">{{ class_basename($type) }} #{{ $id }}</h3>
        <div class="card-tools"><a href="{{ route('admin.activity-log.index') }}" class="btn btn-sm btn-secondary">সব লগ</a></div></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-sm table-striped mb-0">
            <thead><tr><th>সময়</th><th>ব্যবহারকারী</th><th>ঘটনা</th><th>বিবরণ</th><th></th></tr></thead>
            <tbody>
            @forelse($activities as $a)
                <tr>
                    <td>{{ $a->created_at->format('d M, Y h:i A') }}</td>
                    <td>{{ $a->causer->name ?? 'সিস্টেম' }}</td>
                    <td><span class="badge badge-info">{{ $a->event ?? $a->description }}</span></td>
                    <td>{{ $a->description }}</td>
                    <td><a href="{{ route('admin.activity-log.show', $a) }}" class="btn btn-xs btn-outline-primary">দেখুন</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">কোনো রেকর্ড নেই</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $activities->links() }}</div>
</div>
@endsection
