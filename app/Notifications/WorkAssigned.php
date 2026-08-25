<?php

namespace App\Notifications;

use App\Models\Work;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WorkAssigned extends Notification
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
            ->subject('Pekerjaan Baru Ditugaskan - ' . $this->work->work_number)
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Anda mendapatkan penugasan pekerjaan baru:')
            ->line('**' . $this->work->work_number . ' — ' . $this->work->title . '**')
            ->line('Target selesai: ' . ($this->work->target_date?->format('d M Y') ?? '-'))
            ->action('Lihat Pekerjaan', url('/works/' . $this->work->id));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Pekerjaan Baru Ditugaskan',
            'message' => "Pekerjaan {$this->work->work_number} — {$this->work->title} telah ditugaskan kepada Anda.",
            'work_id' => $this->work->id,
            'work_number' => $this->work->work_number,
            'icon' => 'bi-clipboard-check',
            'color' => 'primary',
        ];
    }
}
