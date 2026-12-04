@extends('admin.app')
@section('page-title', 'নোটিফিকেশন পাঠান')
@section('content')
<form action="{{ route('admin.notifications.send') }}" method="POST">
    @csrf
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    <div class="card card-primary"><div class="card-body">
        <div class="form-group"><label>শিরোনাম *</label><input name="title" class="form-control" value="{{ old('title') }}" required maxlength="200"></div>
        <div class="form-group"><label>বার্তা *</label><textarea name="message" rows="4" class="form-control" required>{{ old('message') }}</textarea></div>
        <div class="form-group"><label>প্রাপক *</label>
            <select name="audience" class="form-control">
                @foreach(['all'=>'সবাই','students'=>'শিক্ষার্থী','teachers'=>'শিক্ষক','guardians'=>'অভিভাবক','admins'=>'অ্যাডমিন'] as $k=>$v)<option value="{{ $k }}" @selected(old('audience')==$k)>{{ $v }}</option>@endforeach
            </select></div>
        <label><input type="checkbox" name="send_sms" value="1"> SMS-ও পাঠান</label>
    </div>
    <div class="card-footer"><button class="btn btn-primary"><i class="fas fa-paper-plane"></i> পাঠান</button></div></div>
</form>
@endsection
