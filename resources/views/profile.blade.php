@extends("layout")

@section("content1")

    @if (Session::has("success"))
    <div class="alert alert-success">{{Session::get("success")}}</div>
    
    @endif

    <h2>{{__("My Personal space")}}</h2>

    <div>{{__("Dear :name! Welcome to your personal dashboard. If you wish to change any of the details below, you can do so by clicking on the \"Modify my details\" menu item.", ["name"=>Auth::user()->name])}}</div>
    <br>
    <ul>{{__("My name").":"." ".Auth::user()->name}}</ul>
    <ul>{{__("My email address").":"." ". Auth::user()->email}}</ul>
    <ul>{{__("My phone").":"." ". Auth::user()->phone}}</ul>



@endsection