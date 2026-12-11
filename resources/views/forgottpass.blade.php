@extends("layout")

@section("content1")


<h2>{{__("Request a new password")}}</h2>

@if (Session::has("success"))
<div class="alert alert-success">{{Session::get("success")}}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" >{{__("Fill in the email field")}}</div>
@endif


<form action="{{route("forgottpass.store")}}" method="POST" class="col-md-5">
@csrf

<label for="email">{{__("If you have forgotten your password and would like to request a new one, please provide your email address.")}}</label>
<br>
<br>
<input type="email" name="email" id="email"  class="form-control rounded-4">
@error('email')
@enderror
<br>
<br>
<button class="btn btn-success">{{__("Request a new password")}}</button>




</form>




@endsection