@extends('layout')

@section("content1")


<h2>{{__("Modify my details")}}</h2>


<form action="{{route("profile.update", Auth::id())}}" method="POST" class="col-md-8">
@csrf
@method("PUT")

<label for="name">{{__("Please, give your new name")}}</label>
    <br>
    <input type="text" name="name"  value="{{old("name", Auth::user()->name)}}"  class="form-control rounded-4">
    @error('name')
        <div class="alert alert-danger">{{$message}}</div>
    @enderror

    <br>

    <label for="email">{{__("Please, give your new email adress")}}</label>
    <br>
    <input type="text" name="email"  value="{{old("email", Auth::user()->email)}}"  class="form-control rounded-4">
    @error('email')
        <div class="alert alert-danger">{{$message}}</div>
    @enderror
    <br>


    <label for="phone">{{__("Please, give your new phone number")}}</label>
    <br>
    <input type="tel" name="phone"  value="{{old("phone", Auth::user()->phone)}}"  class="form-control rounded-4">
    @error('phone')
        <div class="alert alert-danger">{{$message}}</div>
    @enderror
    <br>




    <label for="current_password">{{__("Please, give your old password")}}</label>
    <br>
    <input type="password" name="current_password"  class="form-control rounded-4" >
    @error('current_password')
        <div class="alert alert-danger" >{{$message}}</div>
    @enderror
    <br>


    <label for="password">{{__("Please, give your new password")}}</label>
    <br>
    <input type="password" name="password"  class="form-control rounded-4" >
    @error('password')
        <div class="alert alert-danger" >{{$message}}</div>
    @enderror
    <br>


    <label for="password_confirmation">{{__("Please, confirmed your new password")}}</label>
    <br>
    <input type="password" name="password_confirmation"  class="form-control rounded-4" >
    <br>
    <br>
   
    <button class="btn btn-success" >{{__("Modify data")}}</button>
    <br>
    <br>






</form>




@endsection