<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * Email tautan reset kata sandi, dikirim lewat antrean (tabel jobs).
 * Isi antrean dienkripsi karena memuat token reset.
 */
class ResetSandi extends ResetPassword implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 10;

    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject('Reset kata sandi')
            ->greeting('Halo!')
            ->line('Kami menerima permintaan untuk mengganti kata sandi akun Anda.')
            ->action('Ganti kata sandi', $url)
            ->line('Tautan ini berlaku '.config('auth.passwords.users.expire').' menit.')
            ->line('Abaikan email ini jika Anda tidak memintanya.')
            ->salutation('Terima kasih');
    }
}
