@extends('admin.app')
@section('page-title', 'অভিভাবক সম্পাদনা')

@section('content')
<form action="{{ route('admin.guardians.update', $guardian) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">অভিভাবকের তথ্য</h3></div>
                <div class="card-body"><div class="row">
                    <div class="col-md-6 form-group"><label>নাম (English) *</label><input type="text" name="name" class="form-control" value="{{ old('name', $guardian->name) }}" required></div>
                    <div class="col-md-6 form-group"><label>নাম (বাংলা)</label><input type="text" name="name_bn" class="form-control" value="{{ old('name_bn', $guardian->name_bn) }}"></div>
                    <div class="col-md-4 form-group"><label>সম্পর্ক</label>
                        <select name="relation" class="form-control">
                            @foreach(['Father'=>'পিতা','Mother'=>'মাতা','Guardian'=>'অভিভাবক','Uncle'=>'চাচা','Aunt'=>'খালা/ফুফু'] as $k=>$v)
                                <option value="{{ $k }}" @selected(old('relation', $guardian->relation)==$k)>{{ $v }}</option>
                            @endforeach
                        </select></div>
                    <div class="col-md-4 form-group"><label>মোবাইল *</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $guardian->phone) }}" required></div>
                    <div class="col-md-4 form-group"><label>পেশা</label><input type="text" name="occupation" class="form-control" value="{{ old('occupation', $guardian->occupation) }}"></div>
                    <div class="col-md-6 form-group"><label>NID</label><input type="text" name="nid" class="form-control" value="{{ old('nid', $guardian->nid) }}"></div>
                    <div class="col-md-6 form-group"><label>বর্তমান ঠিকানা</label><input type="text" name="present_address" class="form-control" value="{{ old('present_address', $guardian->present_address) }}"></div>
                    <div class="col-md-12 form-group"><label>স্থায়ী ঠিকানা</label><input type="text" name="permanent_address" class="form-control" value="{{ old('permanent_address', $guardian->permanent_address) }}"></div>
                </div>
                <hr><h5>সন্তান</h5>
                @php $selected = old('student_ids', $guardian->students->pluck('id')->all()); @endphp
                <select name="student_ids[]" class="form-control select2" multiple required>
                    @foreach($students as $s)
                        <option value="{{ $s->id }}" @selected(in_array($s->id, $selected))>{{ $s->name }} ({{ $s->student_id }})</option>
                    @endforeach
                </select>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-success">
                <div class="card-header"><h3 class="card-title">ছবি</h3></div>
                <div class="card-body text-center">
                    <img id="preview" src="{{ $guardian->photo ? asset('storage/'.$guardian->photo) : 'https://ui-avatars.com/api/?name='.urlencode($guardian->name).'&size=150' }}" class="img-thumbnail mb-2" width="150">
                    <input type="file" name="photo" accept="image/*" onchange="document.getElementById('preview').src=window.URL.createObjectURL(this.files[0])" class="form-control-file">
                </div>
                <div class="card-footer">
                    <button class="btn btn-success btn-block"><i class="fas fa-save"></i> আপডেট</button>
                    <a href="{{ route('admin.guardians.index') }}" class="btn btn-secondary btn-block">বাতিল</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
