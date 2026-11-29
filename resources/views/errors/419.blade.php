@extends('errors.base')

@section('code', '419')
@section('title', 'Page expired')
@section('message', 'This page was open for too long, so it expired for your security. Please reload the page and try again.')

@section('extra')
    <button type="button" class="btn btn-primary" onclick="window.location.reload()">Reload page</button>
@endsection
