@component('mail::message')
# Transfer Notification

Hello {{ $details['teacher_name'] }}, this is to notify that you have 
been transferred from {{ $details['previous_school_name'] }} to {{$details['new_school_name']}}.

Please make sure you report to your new school as soon as possible.

@component('mail::button', ['url' => 'https://ogsera.ogunstate.gov.ng'])
OGSERA
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
