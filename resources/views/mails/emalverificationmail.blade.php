<x-mail::message>




{{__("Dear :name! You registered on the mamental.hu website using the email address :email at :time. If this was you, please click the \"Confirm Registration\" button below within 24 hours to confirm your registration; otherwise, your registration will be automatically deleted at :deletetime. If you did not register, please disregard this email.",["name"=>$user->name, "email"=>$user->email, "time"=>now()->locale(config("app.locale"))->translatedFormat("Y-m-d -l H:i"), "deletetime"=>now()->addDays(2)->locale(config("app.locale"))->translatedFormat("Y-m-d -l H:i")])}}



<x-mail::button :url="url('/register/verify/'.$email_verified_token)">
{{__("Confirm Registration")}}

</x-mail::button><img style=" width:100px !important"  src="{{$message->embed(public_path("mamentallogo.jfif"))}}" alt="">


{{__("Best regards")}}<br>
{{ config('app.name') }}

<br>
 <div>  {{__("Angéla Mészáros, Workplace Mental Health Specialist")}} </div>
 <div> {{__("Contact")}}: mamentalangi@gmail.com </div>
 <div> {{__("Phone")}}: +36705662675</div>
<br>
 <div style="text-align: center">{{__("Support for emotional balance and mindful daily living.")}}</div>
</x-mail::message>
