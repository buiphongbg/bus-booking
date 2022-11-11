@extends('layouts.master')
@section('title', 'Invoice Template')
@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Invoice template') }}</a></li>
        </ul>
        <form action="{{ route('settings.update_invoice_template') }}" method="post" class="form-box">
            @csrf
            <h4 class="form-box-header">{{ __('Invoice template') }}</h4>
            <div class="form-box-content">
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <p>Các tham số hỗ trợ: <code>[from_location_name]</code> <code>[to_location_name]</code>
                            <code>[from_location_address]</code> <code>[to_location_address]</code>
                            <code>[from_location_phone]</code> <code>[to_location_phone]</code>
                            <code>[invoice]</code> <code>[booked_seats]</code> <code>[bus_index]</code>
                            <code>[bus_type]</code><code>[hotline]</code><code>[current_time]</code>
                            <code>[route]</code><code>[p_code]</code><code>[agent_nickname]</code>
                            <code>[customer_name]</code> <code>[customer_phone]</code><code>[company_name]</code>
                            <code>[start_date]</code> <code>[start_time]</code><code>[logo]</code>
                        </p>
                        <div class="form-group">
                            <label class="control-label">{{ __('Company name') }}</label>
                            <input type="text" name="invoice_company_name" class="form-control input-sm" value="{{ $settings['invoice_company_name'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label class="control-label">{{ __('Invoice template') }}</label>
                            <textarea class="form-control summernote" name="invoice_template">
                                {{ $settings['invoice_template'] ?? '' }}
                            </textarea>
                        </div>
                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-sm btn-primary">{{ __('Lưu thiết lập') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@stop
@push('styles')
    <link href="{{ asset('plugins/summernote/summernote.min.css') }}" rel="stylesheet">
@endpush
@push('scripts')
    <script src="{{ asset('plugins/summernote/summernote.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 520,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });
    </script>
@endpush
