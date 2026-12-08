<?php

namespace App\Mail;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;

?>


<h1 class="email-title"> Thank you for contacting us!</h1>

<p> Dear {{$name}},</p>

<p> We have succesfully received your message and will get back to you as soon as possible. </p>

<p> Your submitted details:</p>

<p> You contacted us with the problem: {{$subject}}</p>
<p>With the message {{$message}}</p>






