@extends('errors.base')

@section('code', '503')
@section('title', "We'll be right back")
@section('message', "G.S. SIA Realty is down for a short maintenance break. Please check back in a few minutes.")

@section('extra')
    <button type="button" class="btn btn-primary" onclick="window.location.reload()">Try again</button>
@endsection
