<?php

namespace App\Models\Pmb;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $table = 'pmb_payments';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['nominal_tagihan' => 'decimal:2'];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class, 'registration_id');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function installments(): HasMany
    {
        return $this->hasMany(PaymentInstallment::class, 'payment_id')->orderBy('created_at')->orderBy('id');
    }

    public function paidAmount(): float
    {
        $installments = $this->relationLoaded('installments')
            ? $this->installments
            : $this->installments()->get();

        if ($installments->isEmpty()) {
            return $this->status === 'lunas' ? (float) $this->nominal_tagihan : 0.0;
        }

        return (float) $installments->where('status', 'lunas')->sum('nominal_bayar');
    }

    public function pendingAmount(): float
    {
        $installments = $this->relationLoaded('installments')
            ? $this->installments
            : $this->installments()->get();

        return (float) $installments->where('status', 'menunggu_verifikasi')->sum('nominal_bayar');
    }

    public function remainingAmount(): float
    {
        return max(0.0, (float) $this->nominal_tagihan - $this->paidAmount());
    }

    public function availableInstallmentAmount(): float
    {
        return max(0.0, (float) $this->nominal_tagihan - $this->paidAmount() - $this->pendingAmount());
    }

    public function isInitialPayment(): bool
    {
        return $this->paidAmount() <= 0 && $this->pendingAmount() <= 0 && (float) $this->nominal_tagihan > 0;
    }

    public function minimumPayableAmount(): float
    {
        $available = $this->availableInstallmentAmount();
        if ($available <= 0) {
            return 0.0;
        }

        if ($this->isInitialPayment()) {
            return min($available, round((float) $this->nominal_tagihan * 0.5, 2));
        }

        return min($available, 1.0);
    }

    public function syncFromInstallments(): void
    {
        $installments = $this->installments()->get();
        if ($installments->isEmpty()) {
            return;
        }

        $paid = (float) $installments->where('status', 'lunas')->sum('nominal_bayar');
        $hasPending = $installments->contains(fn (PaymentInstallment $item) => $item->status === 'menunggu_verifikasi');
        $hasRejected = $installments->contains(fn (PaymentInstallment $item) => $item->status === 'ditolak');
        $latestProof = $installments->pluck('file_bukti_bayar')->filter()->last();
        $latestVerifier = $installments->where('status', 'lunas')->pluck('verified_by')->filter()->last();

        if ($paid >= (float) $this->nominal_tagihan) {
            $status = 'lunas';
        } elseif ($hasPending) {
            $status = 'menunggu_verifikasi';
        } elseif ($hasRejected && $paid <= 0) {
            $status = 'ditolak';
        } else {
            $status = 'pending';
        }

        $this->update([
            'status' => $status,
            'file_bukti_bayar' => $latestProof ?: $this->file_bukti_bayar,
            'verified_by' => $status === 'lunas' ? $latestVerifier : null,
        ]);
    }
}
