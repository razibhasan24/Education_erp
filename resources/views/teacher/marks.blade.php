@extends('teacher.app')
@section('page-title', 'মার্ক এন্ট্রি')

@section('content')
<div class="card card-primary">
    <form method="GET" class="card-body form-inline">
        <select name="exam_subject_id" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
            <option value="">-- পরীক্ষা / বিষয় --</option>
            @foreach($examSubjects as $es)
                <option value="{{ $es->id }}" @selected($examSubjectId == $es->id)>
                    {{ $es->exam->name ?? '' }} — {{ $es->schoolClass->name_bn ?? $es->schoolClass->name ?? '' }} — {{ $es->subject->name_bn ?? $es->subject->name ?? '' }}
                </option>
            @endforeach
        </select>
    </form>
</div>

@if($selectedSubject && $students->isNotEmpty())
<form method="POST" action="{{ route('teacher.marks.store') }}">
    @csrf
    <input type="hidden" name="exam_subject_id" value="{{ $selectedSubject->id }}">
    <div class="card">
        <div class="card-header"><h3 class="card-title">পূর্ণমান: {{ $selectedSubject->full_marks }} | পাশ নম্বর: {{ $selectedSubject->pass_marks }}</h3></div>
        <div class="card-body table-responsive p-0">
            <table class="table table-sm table-bordered mb-0">
                <thead class="thead-light"><tr><th>রোল</th><th>নাম</th><th>লিখিত ({{ $selectedSubject->written_marks }})</th><th>MCQ ({{ $selectedSubject->mcq_marks }})</th><th>ব্যবহারিক ({{ $selectedSubject->practical_marks }})</th><th>অনুপস্থিত</th></tr></thead>
                <tbody>
                @foreach($students as $st)
                    @php $m = $existing[$st->id] ?? null; @endphp
                    <tr>
                        <td>{{ $st->roll_number }}</td>
                        <td>{{ $st->name_bn ?: $st->name }}</td>
                        <td><input type="number" step="0.01" min="0" max="{{ $selectedSubject->written_marks ?: $selectedSubject->full_marks }}" name="written[{{ $st->id }}]" value="{{ $m->written_marks ?? 0 }}" class="form-control form-control-sm"></td>
                        <td><input type="number" step="0.01" min="0" max="{{ $selectedSubject->mcq_marks ?: $selectedSubject->full_marks }}" name="mcq[{{ $st->id }}]" value="{{ $m->mcq_marks ?? 0 }}" class="form-control form-control-sm"></td>
                        <td><input type="number" step="0.01" min="0" max="{{ $selectedSubject->practical_marks ?: $selectedSubject->full_marks }}" name="practical[{{ $st->id }}]" value="{{ $m->practical_marks ?? 0 }}" class="form-control form-control-sm"></td>
                        <td class="text-center"><input type="checkbox" name="is_absent[{{ $st->id }}]" value="1" @checked($m && $m->is_absent)></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer"><button class="btn btn-primary"><i class="fas fa-save"></i> সংরক্ষণ করুন</button></div>
    </div>
</form>
@elseif($selectedSubject)
<div class="alert alert-warning">এই ক্লাসে কোনো সক্রিয় শিক্ষার্থী নেই।</div>
@endif
@endsection
