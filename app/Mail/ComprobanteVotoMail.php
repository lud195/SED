<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ComprobanteVotoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $numeroComprobante;

    public function __construct(string $numeroComprobante)
    {
        $this->numeroComprobante = $numeroComprobante;
    }

    public function build()
    {
        return $this->subject('Tu Comprobante de Voto')
                    ->view('emails.comprobante');
    }
}
