@extends('layouts.master')
@section('title', 'Security - Access Limit')
@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Security - Access Limit') }}</a></li>
        </ul>
        <form action="{{ route('settings.update') }}" method="post" class="form-box" id="access-limit-form">
            @csrf
            <h4 class="form-box-header">{{ __('Security & Access Limit') }}</h4>
            <div class="form-box-content">
                <h5>{{ __('Allows domain(s) and IP(s) to access') }}</h5>
                <div class="row form-horizontal">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-2 col-md-offset-2">
                                <label class="control-label">{{ __('Enter domain') }}</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="limit_domain" class="form-control"/>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-primary btn-sm"
                                        @click="addLimitDomain($event)">{{ __('Add') }}</button>
                            </div>
                        </div>
                        <div class="row mb-10">
                            <div class="col-md-2 col-md-offset-2">{{ __('Domain list') }}</div>
                            <div class="col-md-4">
                                <div class="list-item-wrapper">
                                    <div class="selectable-item" v-for="(domain, key) in limitDomains"
                                         v-bind:data-id="key"
                                         :class="{selected: selectedDomains.indexOf(domain) >= 0}"
                                         @click="toggleSelectDomain(domain)"
                                    >@{{ domain }}</div>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger btn-sm" @click="removeLimitDomain">{{ __('Remove') }}</button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2 col-md-offset-2">
                                <label class="control-label">{{ __('Enter IP') }}</label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="limit_ip" class="form-control"/>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-primary btn-sm"
                                        @click="addLimitIP($event)">{{ __('Add') }}</button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2 col-md-offset-2">{{ __('IP list') }}</div>
                            <div class="col-md-4">
                                <div class="list-item-wrapper">
                                    <div class="selectable-item" v-for="(ip, key) in limitIPs"
                                         v-bind:data-id="key"
                                         :class="{selected: selectedIPs.indexOf(ip) >= 0}"
                                         @click="toggleSelectIP(ip)"
                                    >@{{ ip }}</div>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger btn-sm" @click="removeLimitIP">{{ __('Remove') }}</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row mb-10">
                            <div class="col-md-3">
                                <label class="control-label">{{ __('Watchlist') }}</label>
                            </div>
                            <div class="col-md-1">
                                <label class="control-label">{{ __('Limit') }}</label>
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="ip_watchlist_limit" class="form-control" value="{{ $settings['ip_watchlist_limit'] ?? 100 }}"/>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-primary btn-sm"
                                        @click="updateWatchlistIpLimit()">{{ __('Update') }}</button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="list-item-wrapper">
                                    <div class="selectable-item" v-for="(ip, key) in watchlistIPs"
                                         v-bind:data-id="key"
                                         :class="{selected: selectedWatchlistKeys.indexOf(key) >= 0}"
                                         @click="toggleSelectWatchlistIP(key)"
                                    >@{{ ip }}</div>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger btn-sm mb-10" @click="removeWatchlistIp">{{ __('Remove') }}</button>
                                <button type="button" class="btn btn-danger btn-sm" @click="removeAllWatchlistIp">{{ __('Remove All') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@stop
@push('scripts')
    <script>
        const SETTINGS = JSON.parse(atob('{{ base64_encode(json_encode($settings)) }}'));
    </script>
    <script src="https://unpkg.com/vue@3"></script>
    <script src="{{ asset('js/setting_access_limit.js?v=1.0.1') }}"></script>
@endpush
