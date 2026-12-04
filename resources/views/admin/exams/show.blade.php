@extends('admin.app')
@section('page-title', 'পরীক্ষার বিবরণ')

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">{{ $exam->name_bn ?: $exam->name }}</h3>
        <div class="card-tools">
            <a href="{{ route('admin.exams.subjects', $exam) }}" class="btn btn-sm btn-light">বিষয় ব্যবস্থাপনা</a>
            <a href="{{ route('admin.exams.marks', $exam) }}" class="btn btn-sm btn-light">মার্ক এন্ট্রি</a>
            <a href="{{ route('admin.exams.result', $exam) }}" class="btn btn-sm btn-light">ফলাফল</a>
        </div>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">ধরন</dt><dd class="col-sm-9">{{ $exam->exam_type }}</dd>
            <dt class="col-sm-3">শুরু</dt><dd class="col-sm-9">{{ optional($exam->start_date)->format('d M, Y') ?? '-' }}</dd>
            <dt class="col-sm-3">শেষ</dt><dd class="col-sm-9">{{ optional($exam->end_date)->format('d M, Y') ?? '-' }}</dd>
            <dt class="col-sm-3">ফলাফল প্রকাশ</dt><dd class="col-sm-9">{!! $exam->is_published ? '<span class="badge badge-success">প্রকাশিত</span>' : '<span class="badge badge-secondary">অপ্রকাশিত</span>' !!}</dd>
            <dt class="col-sm-3">বিবরণ</dt><dd class="col-sm-9">{{ $exam->description ?: '-' }}</dd>
        </dl>
    </div>
</div>
<div class="card">
    <div class="card-header"><h3 class="card-title">পরীক্ষার বিষয়সমূহ</h3></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-sm table-striped mb-0">
            <thead><tr><th>ক্লাস</th><th>বিষয়</th><th>গ্রুপ</th><th>পূর্ণমান</th><th>পাশ</th><th>তারিখ</th></tr></thead>
            <tbody>
            @forelse($exam->examSubjects as $es)
                <tr>
                    <td>{{ $es->schoolClass->name_bn ?? $es->schoolClass->name ?? '-' }}</td>
                    <td>{{ $es->subject->name_bn ?? $es->subject->name ?? '-' }}</td>
                    <td>{{ $es->group->name ?? '-' }}</td>
                    <td>{{ $es->full_marks }}</td><td>{{ $es->pass_marks }}</td>
                    <td>{{ $es->exam_date ? \Illuminate\Support\Carbon::parse($es->exam_date)->format('d M, Y') : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">কোনো বিষয় যোগ করা হয়নি</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
