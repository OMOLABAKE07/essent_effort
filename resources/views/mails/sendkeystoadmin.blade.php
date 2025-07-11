@component('mail::message')
# Dear School Administrator,

Below information are your details in response to your school API credentials request.<br>

<p><b>School Credentials key</b></p> <br> 
<p>
<b>Public  key</b> <br>  {{$details['public_key']}}
</p>
<p>
<b>Private  key</b> <br>  {{$details['private_key']}}
</p>
<p>
<b>School  code</b> <br>  {{$details['school_code']}}
</p>



Thanks,<br>
{{ config('app.name') }}
@endcomponent
