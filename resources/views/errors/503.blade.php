@extends('errors::minimal')

@section('title', __('Service Unavailable'))
@section('code', '503')
@section('icon')
    <i class="fas fa-tools text-3xl bg-gradient-to-r from-yellow-400 to-amber-400 bg-clip-text text-transparent"></i>
@endsection
@section('message', __('We are currently performing routine maintenance to keep your experience shiny and healthy.'))
