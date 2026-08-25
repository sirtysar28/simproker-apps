<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Work;
use App\Notifications\OverdueAlert;
use App\Support\ResolvesAdminRoles;
use Illuminate\Console\Command;

class CheckOverdueWorks extends Command
{
    use ResolvesAdminRoles;
    protected $signature = 'works:check-overdue';

    protected $description = 'Cek pekerjaan melewati target dan kirim notifikasi ke admin';

    public function handle(): int
    {
        $overdueWorks = Work::overdue()
            ->whereDoesntHave('verifications')
            ->whereDate('updated_at', '<=', now()->subDay()->toDateString())
            ->get();

        if ($overdueWorks->isEmpty()) {
            $this->info('Tidak ada pekerjaan overdue baru.');
            return self::SUCCESS;
        }

        $admins = $this->adminUsersQuery()->get();

        $notified = 0;
        foreach ($overdueWorks as $work) {
            // Hanya kirim jika belum ada notifikasi overdue yang sama hari ini
            $alreadyNotified = $admins->contains(fn ($admin) => $admin->notifications()
                ->where('type', OverdueAlert::class)
                ->whereJsonContains('data->work_id', $work->id)
                ->whereDate('created_at', today())
                ->exists());

            if (!$alreadyNotified) {
                foreach ($admins as $admin) {
                    $admin->notify(new OverdueAlert($work));
                }
                $notified++;
            }
        }

        $this->info("{$notified} pekerjaan overdue dinotifikasikan.");

        return self::SUCCESS;
    }
}
