@extends('errors.base')

@section('code', '429')
@section('title', 'Too many requests')
@section('message', "You're doing that a little too fast. Please wait a minute, then try again.")

@section('extra')
    <button type="button" class="btn btn-primary" onclick="window.location.reload()">Try again</button>
@endsection
