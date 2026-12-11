<x-mail::message>


{{__("Dear :name, You requested a new password to access the MAmental website using the email address :email at :time. If you did indeed request a new password, please click the \"Request new password\" button. If this was not you, please disregard this email.", ["name"=>$name, "email"=>$email, "time"=>now()->locale(config("app.locale"))->translatedFormat("Y-m-d -l H:i")])}}

<x-mail::button :url="url('/forgottpass/verify/'.$password_token)">
{{__("Request a new password")}}
</x-mail::button>


<img style=" width:100px !important"  src="{{$message->embed(public_path("mamentallogo.jfif"))}}" alt="">



{{__("Best regards")}}<br>
{{ config('app.name') }}

<br>
 <div>  {{__("Angéla Mészáros, Workplace Mental Health Specialist")}} </div>
 <div> {{__("Contact")}}: mamentalangi@gmail.com </div>
 <div> {{__("Phone")}}: +36705662675</div>
<br>
 <div style="text-align: center">{{__("Support for emotional balance and mindful daily living.")}}</div>

</x-mail::message>
