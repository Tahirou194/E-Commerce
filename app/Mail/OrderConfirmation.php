<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Order;

class OrderConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $pdfPath;

    public function __construct(Order $order, $pdfPath)
    {
        $this->order = $order;
        $this->pdfPath = $pdfPath;
    }

    public function build()
    {
        return $this->subject('Confirmation de votre commande #'.$this->order->id)
            ->markdown('emails.orders.confirmation')
            ->attach(storage_path('app/public/' . $this->pdfPath), [
                'as' => 'facture_'.$this->order->id.'.pdf',
                'mime' => 'application/pdf',
            ]);
    }
}
