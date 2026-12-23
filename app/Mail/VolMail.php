<?php
namespace App\Mail;

use App\Models\Vol;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VolMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Vol $vol) {}

    public function build()
    {
        return $this->subject('Nouveau vol : '.$this->vol->NumeroVol)
                    ->view('emails.vol');
    }
}
