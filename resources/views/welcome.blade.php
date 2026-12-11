@extends('layout')


@section('content1')

    @if (Session::has("success"))
    <div class="alert alert-success">{{Session::get("success")}}</div>
    
    @endif

    <h1> {{__("MAmental - Angéla Mészáros - Workplace Mental Health Specialist")}}</h1>

    <h2>{{__("Mental balance in everyday life and at the workplace")}}</h2>

    <div>{{__("We all encounter life situations where our internal resources run dry, the burdens become too heavy, or we simply need an external perspective to provide support. Through individual mental health consultations and workplace programs, I help you find your way back to yourself and your inner peace.")}}</div>

@endsection