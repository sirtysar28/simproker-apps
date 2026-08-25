<?php

use Illuminate\Support\Facades\Schedule;

// Cek pekerjaan overdue setiap hari jam 07:00 dan kirim notifikasi ke admin
Schedule::command('works:check-overdue')->dailyAt('07:00');
