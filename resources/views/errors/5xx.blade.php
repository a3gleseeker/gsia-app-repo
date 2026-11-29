@extends('errors.base')

@section('code', $exception->getStatusCode())
@section('title', 'Something went wrong on our end')
@section('message', "We hit an unexpected problem. It's not you. Please try again in a moment.")

@section('extra')
    <button type="button" class="btn btn-primary" onclick="window.location.reload()">Try again</button>
@endsection
