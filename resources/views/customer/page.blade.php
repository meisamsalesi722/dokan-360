@extends('customer.layouts.master-one-col' )

@section('head-tag')
<title>{{ $page->name }}</title>

@endsection
@section('content')
 {!! $page->body !!}
@endsection




