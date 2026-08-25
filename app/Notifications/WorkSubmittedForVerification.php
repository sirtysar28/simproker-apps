<?php

namespace App\Notifications;

use App\Models\Work;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WorkSubmittedForVerification extends Notification
{
    use Queueable;

    public function __construct(public Work $work)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('Pekerjaan Menunggu Verifikasi - ' . $this->work->work_number)
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line("Pekerjaan {$this->work->work_number} — {$this->work->title} telah mencapai 100% dan menunggu verifikasi Anda.")
            ->action('Verifikasi Pekerjaan', url('/works/' . $this->work->id));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Menunggu Verifikasi',
            'message' => "Pekerjaan {$this->work->work_number} — {$this->work->title} telah disubmit PIC dan menunggu verifikasi.",
            'work_id' => $this->work->id,
            'work_number' => $this->work->work_number,
            'icon' => 'bi-check2-square',
            'color' => 'info',
        ];
    }
}
