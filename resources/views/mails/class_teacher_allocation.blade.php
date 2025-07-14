@component('mail::message')
# Class Teacher Allocation Notification

Dear <b> Name,</b><br />

<p>
    You have been appointed as the class teacher for the below Class information<br />
</p>
<p>
    School Name: Name of School<br />
    L.G.A: {{$agent['email']}} <br />
    School Code: Name of School<br />
    Session Term: Name of School<br />
    Class: Jss 2A<br />
</p>

Thanks,<br>
{{ config('app.name') }}
@endcomponent