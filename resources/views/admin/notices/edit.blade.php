@extends('admin.app')
@section('page-title', 'নোটিশ সম্পাদনা')
@section('content')
<form action="{{ route('admin.notices.update', $notice) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="card card-primary"><div class="card-body">@include('admin.notices._form')</div>
    <div class="card-footer"><button class="btn btn-primary"><i class="fas fa-save"></i> আপডেট</button> <a href="{{ route('admin.notices.index') }}" class="btn btn-secondary">বাতিল</a></div></div>
</form>
@endsection
