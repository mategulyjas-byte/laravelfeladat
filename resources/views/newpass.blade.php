@extends("layout")

@section("content1")

<h2>{{__("Setting a new password")}}</h2>

<form action="{{route("newpass.store")}}" method="POST" class="col-md-5" >
@csrf


 <label for="password">{{__("Please, give your new password")}}</label>
    <br>
    <input type="password" name="password" class="form-control rounded-4"  >
    <br>
    @error('password')
        <div>{{$message}}</div>
    @enderror
    <br>

    <label for="password_comfirmation">{{__("Please, confirmed your new password")}}</label>
    <br>
    <input type="password" name="password_confirmation" class="form-control rounded-4"  >
    <br>
    <br>

<button class="btn btn-success"  >{{__("Setting")}}</button>

</form>




@endsection