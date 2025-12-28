<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MemberInvitationMail extends Mailable
{
    use SerializesModels;

    /**
     * Create a new message instance.
     */
    public string $name;
    public string $email;
    public string $password;
    public string $role;
    public string $loginUrl;

    public function __construct($name, $email, $role, $password)
    {
        $this->name      = $name;
        $this->email     = $email;
        $this->password  = $password;
        $this->role  = $role;
        $this->loginUrl  = route('login');
    }

    public function build()
    {
        return $this->subject('You\'re Invited to Join Our Team')->view('emails.member_invite_email');
    }
}
