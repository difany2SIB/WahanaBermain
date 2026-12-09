<?php

namespace App\Mail;

use App\Models\wahana;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WahanaBaruMail extends Mailable
{
    use Queueable, SerializesModels;

    public $wahana;

    public function __construct(wahana $wahana)
    {
        $this->wahana = $wahana;
    }

    public function build()
    {
        return $this->subject('🎡 Wahana Baru Telah Hadir!')
                    ->view('emails.wahana-baru');
    }
}