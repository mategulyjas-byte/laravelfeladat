<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="shortcut icon" href="{{asset("mamentallogo.jfif")}}" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="{{asset("style.css")}}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Handlee&family=Over+the+Rainbow&family=Pangolin&family=Permanent+Marker&display=swap" rel="stylesheet">

    <title>{{$title}}</title>
</head>
<body>
    
<header>

  <nav class="navbar navbar-expand-lg ">

                 <img  id="logo1" src="{{asset("mamentallogo.jfif")}}" alt="">
                 <a href="/hu" style="margin-left:20px"><img class="flag" src="{{asset("flaghu.svg")}}" alt="">HU</a>
                 <br>
                 <br>
                 <a href="/en"><img class="flag" src="{{asset("flagen.png")}}" alt="">EN</a>

  <div class="container-fluid">
    <a class="navbar-brand" href="#"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/">{{__("Welcome")}}</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/about">{{__("About Me")}}</a>
        </li>

    <li class="nav-item">
          <a class="nav-link" href="/situation">{{__("How can I help?")}}</a>
        </li>

            <li class="nav-item">
          <a class="nav-link" href="/contact/create">{{__("Contact")}}</a>
        </li>


        @guest
        <li class="nav-item">
          <a class="nav-link" href="/register/create">{{__("Registration")}}</a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="/login/create">{{__("Log in to my personal space")}}</a>
        </li> 
      @endguest
       
      @auth
          
         <li class="nav-item">
          <a class="nav-link" href="/profile">{{__("My Personal space")}}</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{Auth::user()->name}}</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('profile.edit', Auth::id())}}">{{__("Modify my details")}}</a></li>
            <li><a class="dropdown-item" href="/logout">{{__("Logout")}}</a></li>
          </ul>
        </li>

      @endauth

      </ul>
    </div>
  </div>

  <div id="ora"></div>
  </nav>

</header>

<div class="mainaside">
        <aside>
          <h3> <a href="/situation">{{__("How can I help?")}}</a> </h3>
          <br>
              <ul>
                <a href="/situation/index#emotional">{{__("Emotional balance and internal resources")}}</a>  </ul>
              <ul>
                <a href="/situation/index#workplace">{{__("Workplace Well-being and Prevention")}}    </a></ul>
              <ul>
                <a href="/situation/index#relationship">{{__("Relationships and Support")}} </a></ul>
              <ul>
              <a href="/situation/index#positive">  {{__("Positive emotions and mindset")}} </a></ul>
        </aside>

        <main>
           @yield("content1")
        </main>
</div>

<footer>
  <div>{{__("Support for emotional balance and mindful daily living.")}}</div> 
  <div>  {{__("Angéla Mészáros, Workplace Mental Health Specialist")}} </div>
  <div> {{__("Contact")}}: mamentalangi@gmail.com</div>
  <div> Telefon: +36705662675</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
<script src="{{asset('scripts.js')}}"></script>

</body>
</html>