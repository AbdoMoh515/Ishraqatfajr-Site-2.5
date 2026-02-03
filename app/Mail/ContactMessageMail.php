<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data; // البيانات القادمة من المستخدم

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('رسالة جديدة من نموذج التواصل')
                    ->view('emails.contact-message');
    }
}
