@extends('admin.app')
@section('page-title', 'নতুন নোটিশ')
@section('content')
<form action="{{ route('admin.notices.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card card-primary"><div class="card-body">@include('admin.notices._form')</div>
    <div class="card-footer"><button class="btn btn-primary"><i class="fas fa-save"></i> সংরক্ষণ</button> <a href="{{ route('admin.notices.index') }}" class="btn btn-secondary">বাতিল</a></div></div>
</form>
@endsection
