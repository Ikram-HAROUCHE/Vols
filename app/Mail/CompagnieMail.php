<?php

namespace App\Mail;

use App\Models\CompagnieAerienne;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CompagnieMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public CompagnieAerienne $compagnie)
    {
    }

    public function build()
    {
        return $this->subject(
            'Nouvelle compagnie : ' . $this->compagnie->Nom
        )->view('emails.compagnie');
    }
}