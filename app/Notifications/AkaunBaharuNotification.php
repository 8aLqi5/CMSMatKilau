<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AkaunBaharuNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public string $plainPassword,
        public array $roles = [],
        public ?string $gredDg = null,
        public ?string $panitiaSubjek = null,
        public array $subjekDiajar = []
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $labelPeranan = [
            'guru'    => 'Guru Biasa (PdP)',
            'panitia' => 'Ketua Panitia',
            'pk'      => 'Penolong Kanan',
            'ict'     => 'Staf ICT',
        ];

        $senaraiPeranan = collect($this->roles)
            ->map(fn ($r) => $labelPeranan[$r] ?? strtoupper($r))
            ->implode(', ');

        $mail = (new MailMessage)
            ->subject('Akaun Baharu Sistem SK Mat Kilau Telah Didaftarkan')
            ->greeting('Assalamualaikum / Salam Sejahtera, ' . $notifiable->name)
            ->line('Akaun anda telah berjaya didaftarkan oleh pihak Pentadbir ICT.')
            ->line('**Maklumat Akaun Anda:**')
            ->line('• Emel Log Masuk: ' . $notifiable->email)
            ->line('• Kata Laluan Sementara: ' . $this->plainPassword)
            ->line('• Peranan: ' . ($senaraiPeranan ?: 'Guru Biasa (PdP)'));

        if (!empty($this->gredDg)) {
            $mail->line('• Gred DG: ' . $this->gredDg);
        }

        if (!empty($this->panitiaSubjek)) {
            $mail->line('• Ketua Panitia Subjek: ' . $this->panitiaSubjek);
        }

        if (!empty($this->subjekDiajar)) {
            $mail->line('• Mata Pelajaran Diajar: ' . implode(', ', $this->subjekDiajar));
        }

        return $mail
            ->action('Log Masuk ke Sistem', route('login'))
            ->line('Sila tukar kata laluan sementara anda selepas berjaya log masuk demi keselamatan akaun.')
            ->salutation("Sekian, terima kasih.\nPentadbir ICT SK Mat Kilau");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
