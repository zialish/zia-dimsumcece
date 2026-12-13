<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderConfirmation extends Notification
{
    use Queueable;

    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->order;

        $mail = (new MailMessage)
            ->subject('Konfirmasi Pesanan - Dimsum Cece')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Terima kasih telah memesan di Dimsum Cece.')
            ->line('Pesanan kamu berhasil kami terima dengan rincian berikut:')
            ->line('Nomor Pesanan: #' . $order->order_id)
            ->line('Nomor HP: ' . $order->phone)
            ->line('Alamat Pengiriman: ' . $order->delivery_address)
            ->line('Detail Pesanan:');

        foreach ($order->orderDetails as $detail) {
            $mail->line(
                $detail->product->product_name .
                ' x ' . $detail->quantity .
                ' = Rp' . number_format($detail->subtotal, 0, ',', '.')
            );
        }

        $mail->line(
            'Total Pembayaran: Rp' .
            number_format($order->total_price, 0, ',', '.')
        )
        ->line('Status Pesanan: ' . $order->status)
        ->line('Silakan tunggu informasi selanjutnya dari Dimsum Cece.')
        ->line('Terima kasih telah memilih Dimsum Cece!');

        return $mail;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->order_id,
            'total_price' => $this->order->total_price,
            'status' => $this->order->status,
        ];
    }
}
