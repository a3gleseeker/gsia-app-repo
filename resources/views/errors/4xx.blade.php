@extends('errors.base')

@section('code', $exception->getStatusCode())
@section('title', "We couldn't complete that request")
@section('message', 'Something about that request was not right. Please go back and try again.')
