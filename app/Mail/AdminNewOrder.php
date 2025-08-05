<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;

class AdminNewOrder extends Mailable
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
        return $this->subject('Nouvelle commande #'.$this->order->id)
            ->markdown('emails.orders.admin_new')
            ->attach(storage_path('app/public/' . $this->pdfPath), [
                'as' => 'facture_'.$this->order->id.'.pdf',
                'mime' => 'application/pdf',
            ]);
    }
}
