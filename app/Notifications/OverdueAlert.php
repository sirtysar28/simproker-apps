<?php

namespace App\Notifications;

use App\Models\Work;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OverdueAlert extends Notification
{
    use Queueable;

    public function __construct(public Work $work)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('Pekerjaan Melewati Target - ' . $this->work->work_number)
            ->line("Pekerjaan {$this->work->work_number} — {$this->work->title} telah melewati target penyelesaian" . ($this->work->target_date ? ' (' . $this->work->target_date->format('d M Y') . ')' : '') . ".");
    }

    public function toArray(object $notifiable): array
    {
        $daysLate = $this->work->target_date ? $this->work->target_date->diffInDays(now()) : 0;
        return [
            'title' => 'Pekerjaan Overdue',
            'message' => "Pekerjaan {$this->work->work_number} — {$this->work->title} telah melewati target {$daysLate} hari.",
            'work_id' => $this->work->id,
            'work_number' => $this->work->work_number,
            'icon' => 'bi-alarm',
            'color' => 'danger',
        ];
    }
}
