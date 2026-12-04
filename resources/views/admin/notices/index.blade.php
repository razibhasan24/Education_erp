@extends('admin.app')
@section('page-title', 'নোটিশ বোর্ড')

@section('content')
<div class="card">
    <div class="card-header"><a href="{{ route('admin.notices.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> নতুন নোটিশ</a></div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm datatable">
            <thead class="thead-light"><tr><th>শিরোনাম</th><th>প্রাপক</th><th>গুরুত্ব</th><th>প্রকাশ</th><th>মেয়াদ</th><th>অবস্থা</th><th>অ্যাকশন</th></tr></thead>
            <tbody>
            @foreach($notices as $n)
                <tr>
                    <td>{{ $n->title_bn ?: $n->title }}</td>
                    <td>{{ $n->audience }}</td>
                    <td><span class="badge badge-{{ ['low'=>'secondary','normal'=>'info','high'=>'warning','urgent'=>'danger'][$n->priority] ?? 'info' }}">{{ $n->priority }}</span></td>
                    <td>{{ optional($n->publish_date)->format('d M, Y') }}</td>
                    <td>{{ optional($n->expire_date)->format('d M, Y') ?? '-' }}</td>
                    <td>{!! $n->is_published ? '<span class="badge badge-success">প্রকাশিত</span>' : '<span class="badge badge-secondary">খসড়া</span>' !!}</td>
                    <td>
                        <a href="{{ route('admin.notices.edit', $n) }}" class="btn btn-xs btn-warning"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.notices.destroy', $n) }}" method="POST" class="d-inline" onsubmit="return confirm('নিশ্চিত?')">@csrf @method('DELETE')<button class="btn btn-xs btn-danger"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
