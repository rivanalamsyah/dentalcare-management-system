@extends('errors::minimal')

@section('title', __('Page Not Found'))
@section('code', '404')
@section('icon')
    <i class="fas fa-map-marked-alt text-3xl bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent"></i>
@endsection
@section('message', __('Oops! The page you are looking for seems to have wandered off into the wrong clinic.'))
