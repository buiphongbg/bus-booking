@extends('layouts.master')
@section('title', __('Forbidden'))
@section('content')
    <div id="page-content">
        <div class="alert alert-danger">
            <strong>Error 403!</strong> {{ __($exception->getMessage() ?: 'Forbidden') }}
        </div>
    </div>
@endsection
