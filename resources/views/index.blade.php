@extends('layouts.app')

@section('title', 'Titipanquw')

@section('content')

  @include('sections.hero')
  @include('sections.cara-pesan')
  @include('sections.jadwal', ['jadwals'=>$jadwals])
  @include('sections.reward', ['rewards'=>$rewards])
  @include('sections.testimoni', ['testimonials'=>$testimonials])
  @include('sections.faq', ['faqs'=>$faqs])
  @include('sections.contact')

@endsection