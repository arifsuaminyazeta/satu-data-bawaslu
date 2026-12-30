@extends('layouts.app')

@section('title', $page['title'].' · '.$dashboard->title)

@section('content')
    @include('dashboard.partials.report-page', ['page' => $page])
@endsection
