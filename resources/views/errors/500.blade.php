@extends('errors::minimal')

@section('title', __('Server Error'))
@section('code', '500')
@section('icon')
    <i class="fas fa-server text-3xl bg-gradient-to-r from-red-400 to-orange-400 bg-clip-text text-transparent"></i>
@endsection
@section('message', __('Something went wrong on our end. Our dental technicians are already fixing the issue.'))
