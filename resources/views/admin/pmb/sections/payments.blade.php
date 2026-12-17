<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 bg-success-subtle">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-success">Total Perolehan (Terverifikasi)</span>
                    <i class="ti ti-cash fs-4 text-success"></i>
                </div>
                <h4 class="fw-bold mb-1 text-dark">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                <small class="text-muted">{{ $verifiedCount }} transaksi lunas</small>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 bg-warning-subtle">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-warning-emphasis">Menunggu Konfirmasi</span>
                    <i class="ti ti-clock-hour-4 fs-4 text-warning-emphasis"></i>
                </div>
                <h4 class="fw-bold mb-1 text-dark">Rp {{ number_format($totalPending, 0, ',', '.') }}</h4>
                <small class="text-muted">{{ $pendingCount }} bukti transfer perlu dicek</small>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 bg-primary-subtle">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-primary">Sisa Tagihan Belum Lunas</span>
                    <i class="ti ti-wallet fs-4 text-primary"></i>
                </div>
                <h4 class="fw-bold mb-1 text-dark">Rp {{ number_format($totalRemaining, 0, ',', '.') }}</h4>
                <small class="text-muted">Berdasarkan filter periode &amp; jalur</small>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 bg-light">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold text-secondary">Total Data Ditampilkan</span>
                    <i class="ti ti-receipt fs-4 text-secondary"></i>
                </div>
                <h4 class="fw-bold mb-1 text-dark">{{ $paymentItems->count() }}</h4>
                <small class="text-muted">Record transfer &amp; kwitansi</small>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0">
        <h5 class="card-title mb-1">Filter Perolehan &amp; Bukti Transfer</h5>
        <small class="text-muted">Saring total perolehan dan daftar konfirmasi berdasarkan periode, jalur pendaftaran, dan status.</small>
    </div>
    <div class="card-body">
        <form class="row g-3 align-items-end" data-payment-filter-form>
            <div class="col-12 col-md-4">
                <label class="form-label" for="payment-filter-period">Periode</label>
                <select class="form-select" id="payment-filter-period" name="period_id">
                    <option value="">Semua Periode</option>
                    @foreach($periods as $period)
                        <option value="{{ $period->id }}" @selected((int) $periodId === (int) $period->id)>{{ $period->nama_periode }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label" for="payment-filter-path">Jalur Pendaftaran</label>
                <select class="form-select" id="payment-filter-path" name="path_id">
                    <option value="">Semua Jalur</option>
                    @foreach($paths as $path)
                        <option value="{{ $path->id }}" @selected((int) $pathId === (int) $path->id)>{{ $path->nama_jalur }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label" for="payment-filter-status">Status</label>
                <select class="form-select" id="payment-filter-status" name="status">
                    <option value="all" @selected($statusFilter === 'all')>Semua Status</option>
                    <option value="menunggu_verifikasi" @selected($statusFilter === 'menunggu_verifikasi')>Menunggu Verifikasi</option>
                    <option value="lunas" @selected($statusFilter === 'lunas')>Lunas</option>
                    <option value="ditolak" @selected($statusFilter === 'ditolak')>Ditolak</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button class="btn btn-primary w-100" type="submit"><i class="ti ti-filter me-1"></i>Terapkan</button>
                @if($periodId || $pathId || $statusFilter !== 'all')
                    <button class="btn btn-outline-secondary" type="button" data-payment-filter-reset title="Reset filter"><i class="ti ti-refresh"></i></button>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0">
        <h5 class="card-title mb-1">Daftar Konfirmasi Bukti Transfer</h5>
        <small class="text-muted">Periksa bukti transfer calon mahasiswa dan klik Setujui atau Tolak.</small>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle pmb-data-table w-100">
                <thead class="table-light">
                    <tr>
                        <th>Kwitansi &amp; Tanggal</th>
                        <th>Calon Mahasiswa</th>
                        <th>Periode &amp; Jalur</th>
                        <th>Tagihan &amp; Nominal</th>
                        <th>Status</th>
                        <th data-orderable="false" data-searchable="false">Bukti / Kwitansi</th>
                        <th data-orderable="false" data-searchable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paymentItems as $item)
                        @php
                            [$statusLabel, $statusClass] = match($item->status) {
                                'lunas' => ['Lunas', 'success'],
                                'ditolak' => ['Ditolak', 'danger'],
                                'menunggu_verifikasi' => ['Menunggu Verifikasi', 'warning'],
                                default => ['Belum Dibayar', 'secondary'],
                            };
                        @endphp
                        <tr>
                            <td>
                                @if($item->receipt_number)
                                    <code>{{ $item->receipt_number }}</code>
                                @else
                                    <span class="text-muted small">Tagihan #{{ $item->id }}</span>
                                @endif
                                <div class="small text-muted">{{ $item->date?->format('d/m/Y H:i') ?? '-' }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $item->registration?->candidate?->nama_mahasiswa ?? '-' }}</div>
                                <small class="text-muted">{{ $item->registration?->nomor_pendaftaran ?? '-' }}</small>
                            </td>
                            <td>
                                <div>{{ $item->registration?->period?->nama_periode ?? '-' }}</div>
                                <small class="text-muted">{{ $item->registration?->path?->nama_jalur ?? '-' }} · {{ $item->registration?->program1?->nama_prodi ?? '-' }}</small>
                            </td>
                            <td>
                                <div class="fw-bold text-primary">Rp {{ number_format($item->amount, 0, ',', '.') }}</div>
                                <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $item->payment->jenis_tagihan)) }} (Total Rp {{ number_format((float) $item->payment->nominal_tagihan, 0, ',', '.') }})</small>
                                @if($item->notes)
                                    <div class="small text-muted">{{ $item->notes }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $statusClass }}-subtle text-{{ $statusClass }}">{{ $statusLabel }}</span>
                            </td>
                            <td class="text-nowrap">
                                @if($item->proof_url)
                                    <a class="btn btn-sm btn-outline-secondary mb-1" href="{{ $item->proof_url }}" target="_blank" rel="noopener"><i class="ti ti-file-text me-1"></i>Bukti</a>
                                @endif
                                @if($item->receipt_url)
                                    <a class="btn btn-sm btn-outline-primary mb-1" href="{{ $item->receipt_url }}" target="_blank" rel="noopener"><i class="ti ti-receipt me-1"></i>Kwitansi</a>
                                @endif
                                @if(!$item->proof_url && !$item->receipt_url)
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                @if($item->status === 'menunggu_verifikasi')
                                    <div class="d-flex gap-1">
                                        @foreach(['lunas' => 'Setujui', 'ditolak' => 'Tolak'] as $status => $label)
                                            <form method="POST" action="{{ $item->verify_url }}" data-ajax-form class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $status }}">
                                                <button class="btn {{ $status === 'lunas' ? 'btn-success' : 'btn-outline-danger' }} btn-sm" type="submit">{{ $label }}</button>
                                            </form>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted small">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($paymentItems->isEmpty())
            <div class="text-center text-muted py-3">Belum ada data pembayaran untuk filter yang dipilih.</div>
        @endif
    </div>
</div>
