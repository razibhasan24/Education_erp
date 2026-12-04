@extends('teacher.app')
@section('page-title', 'ছাত্র-ছাত্রীর হাজিরা')

@section('content')
<div class="card card-primary">
    <form method="GET" class="card-body form-inline">
        <select name="class_id" class="form-control form-control-sm mr-2" required onchange="this.form.section_id.value='';this.form.submit()">
            <option value="">-- ক্লাস --</option>
            @foreach($myClasses as $c)<option value="{{ $c->id }}" @selected($classId == $c->id)>{{ $c->name_bn ?? $c->name }}</option>@endforeach
        </select>
        <select name="section_id" class="form-control form-control-sm mr-2">
            <option value="">সকল শাখা</option>
            @foreach($sections as $s)<option value="{{ $s->id }}" @selected($sectionId == $s->id)>{{ $s->name }}</option>@endforeach
        </select>
        <input type="date" name="attendance_date" value="{{ $date }}" max="{{ now()->toDateString() }}" class="form-control form-control-sm mr-2">
        <button class="btn btn-sm btn-info">দেখান</button>
    </form>
</div>

@if($classId && $students->isNotEmpty())
<form method="POST" action="{{ route('teacher.attendance.store') }}">
    @csrf
    <input type="hidden" name="class_id" value="{{ $classId }}">
    <input type="hidden" name="section_id" value="{{ $sectionId }}">
    <input type="hidden" name="attendance_date" value="{{ $date }}">
    <div class="card">
        <div class="card-header">
            <div class="card-tools">
                <button type="button" class="btn btn-xs btn-success" onclick="document.querySelectorAll('.st-present').forEach(r=>r.checked=true)">সবাই উপস্থিত</button>
            </div>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-sm table-bordered mb-0">
                <thead class="thead-light"><tr><th>রোল</th><th>নাম</th>
                    @foreach(\App\Models\StudentAttendance::statusLabels() as $k=>$l)<th class="text-center">{{ $l['label'] }}</th>@endforeach
                    <th>মন্তব্য</th></tr></thead>
                <tbody>
                @foreach($students as $st)
                    @php $cur = $existing[$st->id]->status ?? 'present'; @endphp
                    <tr>
                        <td>{{ $st->roll_number }}</td>
                        <td>{{ $st->name_bn ?: $st->name }}</td>
                        @foreach(\App\Models\StudentAttendance::statusLabels() as $k=>$l)
                            <td class="text-center"><input type="radio" class="{{ $k=='present' ? 'st-present' : '' }}" name="statuses[{{ $st->id }}]" value="{{ $k }}" @checked($cur==$k)></td>
                        @endforeach
                        <td><input type="text" name="remarks[{{ $st->id }}]" value="{{ $existing[$st->id]->remarks ?? '' }}" class="form-control form-control-sm" maxlength="255"></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer"><button class="btn btn-primary"><i class="fas fa-save"></i> সংরক্ষণ করুন</button></div>
    </div>
</form>
@elseif($classId)
<div class="alert alert-warning">এই ক্লাসে কোনো সক্রিয় শিক্ষার্থী নেই।</div>
@endif
@endsection
