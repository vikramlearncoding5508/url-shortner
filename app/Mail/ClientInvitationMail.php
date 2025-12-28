<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ClientInvitationMail extends Mailable
{
    use SerializesModels;

    /**
     * Create a new message instance.
     */
    public string $name;
    public string $email;
    public string $password;
    public string $loginUrl;

    public function __construct($name, $email, $password)
    {
        $this->name      = $name;
        $this->email     = $email;
        $this->password  = $password;
        $this->loginUrl  = route('login');
    }

    public function build()
    {
        return $this->subject('You\'re Invited to Join Our Team')->view('emails.client_invite_email');
    }
}
