<?php

namespace App\Models\Pmb;

use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class PaymentInstallment extends Model
{
    protected $table = 'pmb_payment_installments';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'nominal_bayar' => 'decimal:2',
            'tanggal_bayar' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public static function generateReceiptNumber(): string
    {
        do {
            $number = 'KW-PMB-'.now()->format('Ym').'-'.Str::upper(Str::random(6));
        } while (self::where('nomor_kwitansi', $number)->exists());

        return $number;
    }

    public static function notifyPaymentReviewers(string $title, string $message, string $type = 'info'): void
    {
        $recipients = User::query()
            ->whereHas('roles', fn ($query) => $query->whereIn('name', ['Super Admin', 'BAUK']))
            ->get()
            ->unique('id');

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::send($recipients, new SystemNotification([
            'title' => $title,
            'message' => $message,
            'url' => route('admin.pmb.section', ['section' => 'payments']),
            'image' => Auth::user()?->avatar ?? asset('dist/assets/images/profile/user-1.jpg'),
            'type' => $type,
        ]));
    }
}
