<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class UserForgotPasswordMail extends Mailable
{
    public $user;
    public $tempPassword;
    public $data;

    public function __construct($user, $tempPassword, $data)
    {
        $this->user = $user;
        $this->tempPassword = $tempPassword;
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('Your Account Password Reset')
            ->view('emails.forgot-password');
    }
}
