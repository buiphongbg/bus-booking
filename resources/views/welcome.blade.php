@extends('layouts.default')
@section('content')
    <div class="text-center" style="margin-top: 100px;">
        <a href="javascript:" class="btn btn-md btn-primary" onclick="verifyAgentCode()">{{ __('Đăng nhập') }}</a>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('js/start-page.js?v=1.0.0') }}"></script>
@endpush
