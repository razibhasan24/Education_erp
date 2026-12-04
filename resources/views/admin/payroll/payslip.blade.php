@extends('admin.app')
@section('page-title', 'পেস্লিপ')

@section('content')
<div class="card" id="payslip">
    <div class="card-body">
        <div class="text-center mb-3">
            <h4 class="mb-0">{{ config('app.name') }}</h4>
            <div class="text-muted">বেতন পেস্লিপ — {{ $payment->month }}/{{ $payment->year }}</div>
        </div>
        <table class="table table-sm table-bordered">
            <tr><th width="25%">ভাউচার নং</th><td>{{ $payment->voucher_no }}</td><th width="25%">পরিশোধের তারিখ</th><td>{{ optional($payment->payment_date)->format('d M, Y') }}</td></tr>
            <tr><th>নাম</th><td>{{ $payment->teacher->name_bn ?? $payment->teacher->name ?? '-' }}</td><th>পদবি</th><td>{{ $payment->teacher->designation ?? '-' }}</td></tr>
            <tr><th>পরিশোধ পদ্ধতি</th><td>{{ $payment->payment_method }}</td><th>পরিশোধকারী</th><td>{{ $payment->paidBy->name ?? '-' }}</td></tr>
        </table>
        <table class="table table-sm table-bordered">
            <tr><th>মূল বেতন</th><td class="text-right">৳ {{ number_format($payment->basic_salary, 2) }}</td></tr>
            <tr><th>ভাতা</th><td class="text-right">৳ {{ number_format($payment->allowance, 2) }}</td></tr>
            <tr><th>কর্তন</th><td class="text-right">৳ {{ number_format($payment->deduction, 2) }}</td></tr>
            <tr class="table-active"><th>নীট বেতন</th><th class="text-right">৳ {{ number_format($payment->net_salary, 2) }}</th></tr>
        </table>
        @if($payment->remarks)<p class="text-muted">মন্তব্য: {{ $payment->remarks }}</p>@endif
    </div>
    <div class="card-footer no-print">
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> প্রিন্ট</button>
        <a href="{{ route('admin.payroll.index') }}" class="btn btn-secondary">ফিরে যান</a>
    </div>
</div>
@push('styles')<style>@media print{.main-header,.main-sidebar,.main-footer,.content-header,.no-print{display:none!important}.content-wrapper{margin:0!important}}</style>@endpush
@endsection
