@extends('teacher.app')
@section('page-title', 'শিক্ষক ড্যাশবোর্ড')

@section('content')
<div class="row">
    <div class="col-md-4"><div class="small-box bg-primary"><div class="inner"><h3>{{ $stats['assigned_classes'] }}</h3><p>নিযুক্ত ক্লাস</p></div><div class="icon"><i class="fas fa-school"></i></div></div></div>
    <div class="col-md-4"><div class="small-box bg-success"><div class="inner"><h3>{{ $stats['assigned_subjects'] }}</h3><p>নিযুক্ত বিষয়</p></div><div class="icon"><i class="fas fa-book"></i></div></div></div>
    <div class="col-md-4"><div class="small-box bg-info"><div class="inner"><h3>{{ $stats['today_attendance'] }}</h3><p>আজ আপনার নেওয়া হাজিরা</p></div><div class="icon"><i class="fas fa-user-check"></i></div></div></div>
</div>

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">স্বাগতম, {{ $teacher->name_bn ?: $teacher->name }}</h3>
        <div class="card-tools">
            <a href="{{ route('teacher.attendance') }}" class="btn btn-sm btn-success"><i class="fas fa-user-check"></i> হাজিরা নিন</a>
            <a href="{{ route('teacher.marks') }}" class="btn btn-sm btn-primary"><i class="fas fa-pen"></i> মার্ক এন্ট্রি</a>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped mb-0">
            <thead><tr><th>ক্লাস</th><th>শাখা</th><th>বিষয়</th></tr></thead>
            <tbody>
            @forelse($assignments as $a)
                <tr>
                    <td>{{ $a->schoolClass->name_bn ?? $a->schoolClass->name ?? '-' }}</td>
                    <td>{{ $a->section->name ?? 'সকল শাখা' }}</td>
                    <td>{{ $a->subject->name_bn ?? $a->subject->name ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-3">আপনাকে এখনো কোনো ক্লাস/বিষয়ে নিযুক্ত করা হয়নি।</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
