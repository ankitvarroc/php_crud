<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ReceiptMail extends Mailable
{
    public $survey;

    public function __construct($survey)
    {
        $this->survey = $survey;
    }

    public function build()
    {
        return $this->subject('Payment Receipt')
            ->view('emails.receipt')
            ->attach(public_path('receipts/'.$this->survey->id.'.pdf'));
    }
}