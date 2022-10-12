@extends('layouts.master')
@section('title', 'Restriction Area')
@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Email template') }}</a></li>
        </ul>
        <form action="{{ route('settings.update_email_template') }}" method="post" class="form-box">
            @csrf
            <h4 class="form-box-header">{{ __('Email template') }}</h4>
            <div class="form-box-content">
                <div class="row">
                    <div class="col-md-6 col-sm-12">
                        <p>Các tham số hỗ trợ: <code>[from_location_name]</code> <code>[to_location_name]</code>
                            <code>[from_location_address]</code> <code>[to_location_address]</code>
                            <code>[from_location_phone]</code> <code>[to_location_phone]</code>
                            <code>[invoice]</code> <code>[booked_seats]</code> <code>[bus_index]</code>
                            <code>[customer_name]</code> <code>[customer_phone]</code> <code>[book_comment]</code>
                            <code>[start_date]</code> <code>[start_time]</code>
                        </p>
                        <div class="form-group">
                            <label class="control-label">{{ __('Company name') }}</label>
                            <input type="text" name="email_company_name" class="form-control input-sm" value="{{ $settings['email_company_name'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label class="control-label">{{ __('Email template') }}</label>
                            <ul id="example-tabs" class="nav nav-tabs" data-toggle="tabs">
                                <li class="active"><a href="#template-book">BOOK</a></li>
                                <li><a href="#template-cancellation">Cancellation</a></li>
                                <li><a href="#template-change">Change</a></li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane active" id="template-book">
                        <textarea class="form-control summernote" name="book_email_template">
                            {{ $settings['book_email_template'] ?? '' }}
                        </textarea>
                                </div>
                                <div class="tab-pane" id="template-cancellation">
                        <textarea class="form-control summernote" name="cancellation_email_template">
                            {{ $settings['cancellation_email_template'] ?? '' }}
                        </textarea>
                                </div>
                                <div class="tab-pane" id="template-change">
                        <textarea class="form-control summernote" name="change_email_template">
                            {{ $settings['change_email_template'] ?? '' }}
                        </textarea>
                                </div>
                            </div>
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
