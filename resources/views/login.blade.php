@extends('layout')

@section("content1")

    @if (Session::has("success"))
    <div class="alert alert-success">{{Session::get("success")}}</div>
    
    @endif

    @if (Session::has("error"))
    <div class="alert alert-warning">{{Session::get("error")}}</div>
        
    @endif

    <h2>{{__("Log in to my personal space")}}</h2>

    <form action="{{route("login.store")}}" method="POST" class="col-md-5">
        @csrf

        <label for="email">{{__("Please, give your email adress")}}</label>
        <br>
        <input type="email" name="email" id="email" class="form-control rounded-4" >
        <br>

        <label for="password">{{__("Please, give your password")}}</label>
        <br>
        <input type="password" name="password" id="password"  class="form-control rounded-4" >
        <br>

        <label for="remembert_token">{{__("Remember me")}}</label>
        <input type="checkbox" value="true" name="remember_token"  >
        <br>
        <button class="btn btn-success"  >{{__("Login")}}</button>

    </form>
    <br>
    <div>{{__("If you have forgotten your password, click the button below:")}}</div>
    <button class="btn btn-warning"  ><a  href="/forgottpass/create">{{__("Request a new password")}}</a></button>


@endsection