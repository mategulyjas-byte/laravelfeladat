@extends("layout")

@section("content1")

    <h2>{{__("Creating a personal account (registration)")}}</h2>

      @if (Session::has("error"))
    <div class="alert alert-danger">{{Session::get("error")}}</div>
    
    @endif

    <div>{{__("If you would like, we can set up a personal space for you; this will allow us to communicate and coordinate more easily, quickly, and efficiently as we navigate our journey together.")}}</div>

    <br>
    <form action="{{route("register.store")}}" method="POST"  class="col-md-5">
        @csrf
    
        <br>
        <label for="">{{__("Please, give your name")}}</label>
        <br>
        <input type="text" name="name"  value="{{old("name")}}" placeholder="{{__("John Doe")}}"  class="form-control rounded-4">
        @error('name')
            <div class="alert alert-danger">{{$message}}</div>
        @enderror

        <br>
        <label for="">{{__("Please, give your email adress")}}</label>
        <br>
        <input    type="email" name="email"  value="{{old("email")}}" placeholder="{{__("example@example.com")}}" class="form-control rounded-4"    >
        @error('email')
            <div class="alert alert-danger">{{$message}}</div>
        @enderror

        <br>
        <label for="phone">{{__("Please, give your phone number")}}</label>
        <br>
        <input type="tel" name="phone"  value="{{old("phone")}}" placeholder="{{__("705662675")}}" class="form-control rounded-4" >
        @error('phone')
            <div class="alert alert-danger">{{$message}}</div>
        @enderror
        <br>
        
        <label for="password">{{__("Please, give your password")}}</label>
        <br>
        <input type="password" name="password"  class="form-control rounded-4"  >
        @error('password')
            <div class="alert alert-danger">{{$message}}</div>
        @enderror

        <br>
        <label for="password_confirmation">{{__("Please, confirmed your password")}}</label>
        <br>
        <input type="password" name="password_confirmation" class="form-control rounded-4">
        
        <br>
        <button class="btn btn-success">{{__("Create your personal space")}}</button>
        <br>
        <br>

    </form>

@endsection