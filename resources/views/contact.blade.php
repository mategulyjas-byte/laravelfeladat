@extends("layout")


@section("content1")


<h2>{{__("Contact")}}</h2>



<form action="{{route("contact.store")}}" method="POST" class="col-md-5" >
@csrf


    <label for="name">{{__("What can I call you?")}}</label>
    <input type="text" name="name" id="name" value="{{old("name")}}"  placeholder="{{__("Your name")}}" class="form-control rounded-4" >
    @error('name')
        <div class="alert alert-danger" >{{$message}}</div>
    @enderror
    <br>


    <label for="email">{{__("Your email address")}}</label>
    <input type="email" name="email" value="{{old("email")}}" placeholder="{{__("Your email address")}}" class="form-control rounded-4"    >
      @error('email')
        <div class="alert alert-danger"       >{{$message}}</div>
    @enderror


    <br>
    <label for="phone">{{__("Your phone number")}}</label>
    <input type="number" name="phone" value="{{old("phone")}}" placeholder="705662676"    class="form-control rounded-4"  >
    @error('phone')
        <div class="alert alert-danger"    >{{$message}}</div>
    @enderror


    <br>
    <label for="situation">{{__("In what kind of life situation can I help?")}}</label>
    <select name="situation" id="situation"    class="form-control rounded-4" >

        <option value=""></option>

        @foreach ($situations as $situation)

         <option value="{{ $situation}}">  {{__('situation.'.$situation)}}     </option> 

        @endforeach

    </select>

    @error('situation')
    <div class="alert alert-danger"  >{{$message}}</div>
    @enderror  


    <br>
    <label for="contactmessage">{{__("Your message to me")}}</label>
    <textarea name="contactmessage" id="contactmessage" placeholder="{{__("If you have a message or comment to share, please write it to me here.")}}"    class="form-control rounded-4"  rows="7" >
    </textarea>
    <br>
    <button class="btn btn-success"  >{{__("Contact")}}</button>

</form>







@endsection