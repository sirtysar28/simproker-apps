<?php

namespace App\Notifications;

use App\Models\Work;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WorkVerified extends Notification
{
    use Queueable;

    public function __construct(public Work $work, public bool $approved, public ?string $notes = null)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage())
            ->subject(($this->approved ? 'Pekerjaan Disetujui' : 'Pekerjaan Ditolak') . ' - ' . $this->work->work_number)
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line("Pekerjaan {$this->work->work_number} — {$this->work->title} telah " . ($this->approved ? '**DISETUJUI**' : '**DITOLAK**') . ' oleh supervisor.');

        if (!empty($this->notes)) {
            $mail->line('Catatan: ' . $this->notes);
        }

        return $mail->action('Lihat Pekerjaan', url('/works/' . $this->work->id));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->approved ? 'Pekerjaan Disetujui' : 'Pekerjaan Ditolak',
            'message' => "Pekerjaan {$this->work->work_number} — {$this->work->title} " .
                ($this->approved ? 'telah disetujui dan dinyatakan SELESAI.' : 'ditolak. Silakan lakukan perbaikan dan submit ulang.') .
                ($this->notes ? " Catatan: {$this->notes}" : ''),
            'work_id' => $this->work->id,
            'work_number' => $this->work->work_number,
            'icon' => $this->approved ? 'bi-check-circle' : 'bi-x-circle',
            'color' => $this->approved ? 'success' : 'danger',
        ];
    }
}
