<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class OrderUserMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $order;
    public $attachmentsPath;
    protected $data;

    /**
     * Create a new message instance.
     */
    public function __construct($order, $files, $data)
    {
        //
        $this->order = $order;
        $this->attachmentsPath = is_array($files) ? $files : [];
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $email = $this->markdown('email.order')->subject(config('app.name').' '. 'Order Confirmation')->with(["order" => $this->order,'data' => $this->data]);

        if (!empty($this->attachmentsPath)) {
            foreach ($this->attachmentsPath as $filePath) {
                $email->attachFromStorage('/public/' . $filePath);
            }
        }
        // dd($email);
        return $email;
    }
}
