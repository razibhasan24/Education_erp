@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<div class="row">
    <div class="col-md-6 form-group"><label>শিরোনাম (English) *</label><input name="title" class="form-control" value="{{ old('title', $notice->title ?? '') }}" required></div>
    <div class="col-md-6 form-group"><label>শিরোনাম (বাংলা)</label><input name="title_bn" class="form-control" value="{{ old('title_bn', $notice->title_bn ?? '') }}"></div>
    <div class="col-md-6 form-group"><label>বিবরণ (English) *</label><textarea name="content" rows="5" class="form-control" required>{{ old('content', $notice->content ?? '') }}</textarea></div>
    <div class="col-md-6 form-group"><label>বিবরণ (বাংলা)</label><textarea name="content_bn" rows="5" class="form-control">{{ old('content_bn', $notice->content_bn ?? '') }}</textarea></div>
    <div class="col-md-3 form-group"><label>প্রাপক *</label>
        <select name="audience" class="form-control">
            @foreach(['all'=>'সবাই','students'=>'শিক্ষার্থী','teachers'=>'শিক্ষক','guardians'=>'অভিভাবক','staff'=>'কর্মচারী'] as $k=>$v)
                <option value="{{ $k }}" @selected(old('audience', $notice->audience ?? 'all')==$k)>{{ $v }}</option>
            @endforeach
        </select></div>
    <div class="col-md-3 form-group"><label>গুরুত্ব *</label>
        <select name="priority" class="form-control">
            @foreach(['low'=>'কম','normal'=>'সাধারণ','high'=>'উচ্চ','urgent'=>'জরুরি'] as $k=>$v)
                <option value="{{ $k }}" @selected(old('priority', $notice->priority ?? 'normal')==$k)>{{ $v }}</option>
            @endforeach
        </select></div>
    <div class="col-md-3 form-group"><label>প্রকাশের তারিখ *</label><input type="date" name="publish_date" class="form-control" value="{{ old('publish_date', optional($notice->publish_date ?? now())->format('Y-m-d')) }}" required></div>
    <div class="col-md-3 form-group"><label>মেয়াদ শেষ</label><input type="date" name="expire_date" class="form-control" value="{{ old('expire_date', optional($notice->expire_date ?? null)->format('Y-m-d')) }}"></div>
    <div class="col-md-6 form-group"><label>সংযুক্তি (সর্বোচ্চ ৫MB)</label><input type="file" name="attachment" class="form-control-file"></div>
    <div class="col-md-6 form-group pt-4">
        <label class="mr-3"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $notice->is_published ?? true))> প্রকাশিত</label>
        <label><input type="checkbox" name="send_sms" value="1" @checked(old('send_sms', $notice->send_sms ?? false))> SMS পাঠান</label>
    </div>
</div>
