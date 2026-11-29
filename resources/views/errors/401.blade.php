@extends('errors.base')

@section('code', '401')
@section('title', 'Please log in')
@section('message', 'You need to be logged in to see this page.')

@section('extra')
    <a class="btn btn-primary" href="{{ url('/login') }}">Log in</a>
@endsection
