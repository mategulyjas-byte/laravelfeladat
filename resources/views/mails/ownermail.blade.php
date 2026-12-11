<x-mail::message>



{{now()->format("Y-m-d H:i")}} órakor  {{$contact->name}} nevű személy rákattitott a kapcsolatfelvételi űrlapra és aza alábbi adatokat adta meg.

Név: {{$contact->name}}
email cím: {{$contact->email}}
Telefonszám:{{$contact->phone}}
<br>
Az alábbi élethelyzetben kér segtséget: {{__("situation.".$contact->situation)}}
<br>
Egyéb közölnivalója: {{$contact->contactmessage}}

(Érdemes a felvenni a kapcsoaltot az érdeklődővel 24 órán belűl vagyis
 {{now()->addDay()->locale(config("app.locale"))->translatedFormat("Y-m-d -l H:i")}} időpontig.)
 <br>


<x-mail::button :url="'mailto:'.$contact->email">
Kattints ide ha e-mailben írni akarsz az érdeklődőnek</x-mail::button>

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
