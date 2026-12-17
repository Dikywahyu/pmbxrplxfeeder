<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi {{ $installment->nomor_kwitansi }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #f4f6fb;
            color: #1f2937;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .receipt-sheet {
            max-width: 780px;
            margin: 2rem auto;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, .08);
            overflow: hidden;
        }
        .receipt-header {
            background: linear-gradient(120deg, #2b59c3, #4c7bf4);
            color: #fff;
            padding: 1.75rem 2rem;
        }
        .receipt-body {
            padding: 2rem;
        }
        .receipt-amount-box {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            padding: 1.25rem;
        }
        @media print {
            body {
                background: #fff;
            }
            .no-print {
                display: none !important;
            }
            .receipt-sheet {
                margin: 0;
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
            }
            .receipt-header {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
@php
    $paidVerified = $payment->paidAmount();
    $remaining = $payment->remainingAmount();
    [$statusLabel, $statusColor] = match($installment->status) {
        'lunas' => ['TERVERIFIKASI / LUNAS', 'success'],
        'ditolak' => ['DITOLAK', 'danger'],
        default => ['MENUNGGU VERIFIKASI', 'warning'],
    };
@endphp
<div class="container py-3">
    <div class="d-flex justify-content-between align-items-center mb-3 no-print" style="max-width: 780px; margin: 0 auto;">
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.close()">Tutup</button>
        <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="receipt-sheet">
        <div class="receipt-header d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="small text-uppercase opacity-75 fw-semibold">Penerimaan Mahasiswa Baru</div>
                <h4 class="mb-1 fw-bold">KWITANSI PEMBAYARAN</h4>
                <div class="small opacity-90">No. Kwitansi: <strong>{{ $installment->nomor_kwitansi }}</strong></div>
            </div>
            <div class="text-md-end">
                <span class="badge bg-light text-{{ $statusColor }} px-3 py-2 fw-semibold">{{ $statusLabel }}</span>
                <div class="small mt-2 opacity-90">Tanggal: {{ ($installment->tanggal_bayar ?? $installment->created_at)?->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        <div class="receipt-body">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="small text-muted">Sudah diterima dari</div>
                    <div class="fw-bold fs-6">{{ $registration->candidate->nama_mahasiswa }}</div>
                    <div class="small text-muted">NIK: {{ $registration->candidate->nik ?: '-' }}</div>
                    <div class="small text-muted">No. Pendaftaran: <code>{{ $registration->nomor_pendaftaran }}</code></div>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted">Program & Jalur</div>
                    <div class="fw-semibold">{{ $registration->program1?->nama_prodi }} ({{ $registration->program1?->jenjang }})</div>
                    <div class="small text-muted">{{ $registration->period?->nama_periode }} · {{ $registration->path?->nama_jalur }}</div>
                    <div class="small text-muted">Jenis Tagihan: {{ ucfirst(str_replace('_', ' ', $payment->jenis_tagihan)) }}</div>
                </div>
            </div>

            <div class="receipt-amount-box mb-4">
                <div class="row align-items-center g-2">
                    <div class="col-sm-7">
                        <div class="small text-muted">Nominal Pembayaran / Transfer</div>
                        <div class="fs-3 fw-bold text-primary">Rp {{ number_format((float) $installment->nominal_bayar, 0, ',', '.') }}</div>
                        @if($installment->catatan)
                            <div class="small text-muted mt-1">Catatan: {{ $installment->catatan }}</div>
                        @endif
                    </div>
                    <div class="col-sm-5 text-sm-end small">
                        <div>Total Tagihan: <strong>Rp {{ number_format((float) $payment->nominal_tagihan, 0, ',', '.') }}</strong></div>
                        <div>Total Terverifikasi: <strong class="text-success">Rp {{ number_format($paidVerified, 0, ',', '.') }}</strong></div>
                        <div>Sisa Tagihan: <strong class="text-danger">Rp {{ number_format($remaining, 0, ',', '.') }}</strong></div>
                    </div>
                </div>
            </div>

            <div class="row pt-3 border-top small text-muted align-items-end">
                <div class="col-sm-7">
                    <div>Dicatat oleh: {{ $installment->createdBy?->name ?? 'Sistem / Pendaftar' }}</div>
                    @if($installment->verifiedBy)
                        <div>Diverifikasi oleh: {{ $installment->verifiedBy->name }} ({{ $installment->verified_at?->format('d/m/Y H:i') }})</div>
                    @endif
                    <div class="mt-2">Kwitansi ini diterbitkan secara otomatis oleh sistem PMB.</div>
                </div>
                <div class="col-sm-5 text-sm-end mt-3 mt-sm-0">
                    <div class="mb-4">Petugas PMB</div>
                    <div class="fw-semibold text-dark">{{ $installment->verifiedBy?->name ?? 'Admin PMB' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
