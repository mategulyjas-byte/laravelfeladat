<x-mail::message>



{{__("Dear")}} {{ $name }}!

{{ __("I am Angéla Mészáros, a mental health professional, and thank you for placing your trust in me.")}}

{{__("You can be sure that the")}} {{__('situation.'.$situation)}} {{__("during our supportive conversations on this topic, you may discover new directions and possibilities within yourself.")}}

{{__("I will get in touch with you within 24 hours, and we will discuss your options in detail.")}}



<x-mail::button url="mamental.nhely.hu">
{{__("MAmental.nhely.hu")}}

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
