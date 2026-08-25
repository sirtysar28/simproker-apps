<?php

namespace App\Notifications;

use App\Models\Work;
use App\Models\WorkIssue;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class IssueReported extends Notification
{
    use Queueable;

    public function __construct(public WorkIssue $issue)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('Kendala Pekerjaan Dilaporkan - ' . $this->issue->work->work_number)
            ->line("PIC melaporkan kendala '{$this->issue->issue_type}' pada pekerjaan {$this->issue->work->work_number}.")
            ->line($this->issue->description)
            ->action('Lihat Pekerjaan', url('/works/' . $this->issue->work_id));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Kendala Dilaporkan',
            'message' => "Kendala {$this->issue->issue_type} dilaporkan pada pekerjaan {$this->issue->work->work_number}: " . \Illuminate\Support\Str::limit($this->issue->description, 120),
            'work_id' => $this->issue->work_id,
            'work_number' => $this->issue->work->work_number,
            'icon' => 'bi-exclamation-triangle',
            'color' => 'warning',
        ];
    }
}
