@component('mail::message')
# New Contact Form Submission

**Name:** {{ $contact->name }}  
**Email:** {{ $contact->email }}  

**Message:**  
{{ $contact->message }}

@endcomponent
