{{--
Template Name: Front Page
--}}

@extends('layouts.app')

@section('content')
    @include('partials.hero', ['title' => get_the_title(), 'subtitle' => 'Custom Sage Front Page'])

    <div class="container mx-auto py-10">
        {!! apply_filters('the_content', get_the_content()) !!}
    </div>
@endsection