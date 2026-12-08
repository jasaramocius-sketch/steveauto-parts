<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMailManager extends Mailable
{
    use Queueable, SerializesModels;

    public $array;

    public function __construct($array)
    {
        $this->array = $array;
    }

    public function build()
    {
        $mail = $this->view($this->array['view'])
                     ->with($this->array)
                     ->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'))
                     ->subject($this->array['subject']);

        // Admin notification: replies go back to the visitor.
        // Reply to a visitor: replies come back to the shop. Callers that need the
        // second case pass reply_to_* explicitly, since sender_name is the visitor's.
        $reply_to_email = $this->array['reply_to_email'] ?? $this->array['sender_email'] ?? null;
        $reply_to_name  = $this->array['reply_to_name'] ?? $this->array['sender_name'] ?? null;

        if (!empty($reply_to_email)) {
            $mail->replyTo($reply_to_email, $reply_to_name);
        }

        return $mail;
    }
}
