@php
    $referralOptions = ($referrals ?? collect())->map(fn($ref) => [
        (string) $ref->id,
        ($ref->owner?->name ?? $ref->marketing_name ?? 'Marketing') . ($ref->whatsapp ? ' — ' . $ref->whatsapp : '')
    ])->prepend(['', 'Tanpa Referral / Mandiri'])->values();
@endphp
@foreach($registrations as $registration)
    @php
        $hasPaid = $registration->payments->contains(fn($p) => $p->status === 'lunas');
    @endphp
    <tr data-period-id="{{ $registration->period_id ?? '' }}"
        data-path-id="{{ $registration->path_id ?? '' }}"
        data-program-id="{{ $registration->prodi_id_1 ?? '' }}"
        data-referral-id="{{ $registration->referral_id ? (string) $registration->referral_id : 'none' }}"
        data-status="{{ $registration->status }}"
        data-payment-lunas="{{ $hasPaid ? '1' : '0' }}">
        @can('pmb-registration-manage')
            <td class="text-center" data-label="Pilih">
                <input type="checkbox" class="form-check-input pmb-reg-checkbox" value="{{ $registration->id }}" aria-label="Pilih {{ $registration->candidate?->nama_mahasiswa }}">
            </td>
        @endcan
        <td data-label="Pendaftar">
            <strong>{{ $registration->candidate?->nama_mahasiswa }}</strong><br>
            <small>{{ $registration->nomor_pendaftaran }}</small><br>
            <small class="text-muted">
                {{ $registration->candidate?->user?->email ?? $registration->candidate?->email ?? 'Email tidak tersedia' }}
                · {{ $registration->candidate?->handphone ?: 'Nomor HP belum diisi' }}
            </small>
            @can('pmb-registration-manage')
                <form method="POST" action="{{ route('admin.pmb.registrations.desil', $registration->id) }}" data-registration-desil-form class="mt-2">
                    @csrf @method('PATCH')
                    <select class="form-select form-select-sm pmb-desil-select" name="desil" data-registration-desil data-current-desil="{{ $registration->candidate?->desil ?? '' }}" aria-label="Kategori desil mahasiswa">
                        <option value="" @selected(empty($registration->candidate?->desil))>Pilih desil</option>
                        @for($desil = 1; $desil <= 10; $desil++)
                            <option value="{{ $desil }}" @selected((int) ($registration->candidate?->desil ?? 0) === $desil)>Desil {{ $desil }}</option>
                        @endfor
                    </select>
                </form>
            @else
                <br><span class="badge {{ $registration->candidate?->desil ? 'bg-info-subtle text-info' : 'bg-light text-muted' }} mt-1">{{ $registration->candidate?->desil ? 'Desil '.$registration->candidate->desil : 'Desil belum ditentukan' }}</span>
            @endcan
        </td>
        <td data-label="Periode / Jalur / Prodi">
            {{ $registration->period?->nama_periode ?? 'Periode tidak tersedia' }}<br>
            <small>
                {{ $registration->path?->nama_jalur ?? 'Jalur tidak tersedia' }} ·
                {{ $registration->program1?->nama_prodi ?? 'Program studi tidak tersedia' }}
            </small>
            @if($registration->nominal_spp !== null)
                <br><small class="text-primary fw-semibold">SPP/semester: Rp {{ number_format((float) $registration->nominal_spp, 0, ',', '.') }}</small>
            @endif
            @if($registration->referral)
                <br><span class="badge bg-info-subtle text-info mt-1"><i class="ti ti-user-check me-1"></i>Ref: {{ $registration->referral->kode_referral }} ({{ $registration->referral->owner?->name ?? $registration->referral->marketing_name ?? 'Marketing' }})</span>
            @endif
        </td>
        <td data-label="Status seleksi">
            @can('pmb-review')
                <form method="POST" action="{{ route('admin.pmb.registrations.status', $registration->id) }}" data-registration-status-form>
                    @csrf
                    @method('PATCH')
                    <select class="form-select form-select-sm pmb-status-select" name="status" aria-label="Status seleksi" data-current-status="{{ $registration->status }}">
                        @foreach(['draft' => 'Draft', 'berkas_masuk' => 'Berkas masuk', 'review' => 'Dalam review', 'sudah_ujian' => 'Sudah ujian', 'lulus' => 'Lulus', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak', 'mundur' => 'Mundur'] as $value => $label)
                            <option value="{{ $value }}" @selected($registration->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
            @else
                <span class="badge bg-primary-subtle text-primary">{{ str_replace('_', ' ', ucfirst($registration->status)) }}</span>
            @endcan
        </td>
        <td data-label="Berkas">
            <div class="pmb-registration-documents">
            @forelse($registration->documents as $document)
                @php
                    $documentStatusLabel = ['pending' => 'Menunggu', 'valid' => 'Disetujui', 'invalid' => 'Perbaikan'][$document->status_verifikasi] ?? ucfirst($document->status_verifikasi);
                    $documentName = $document->requirement?->nama_dokumen ?? 'Berkas';
                    $normalizedDocumentName = mb_strtolower($documentName);
                    $documentKind = 'default';

                    if (str_contains($normalizedDocumentName, 'ktp')) {
                        $documentKind = 'identity';
                    } elseif (str_contains($normalizedDocumentName, 'keluarga')) {
                        $documentKind = 'family';
                    } elseif (str_contains($normalizedDocumentName, 'sktm')) {
                        $documentKind = 'poverty';
                    } elseif (str_contains($normalizedDocumentName, 'ijazah')) {
                        $documentKind = 'diploma';
                    } elseif (str_contains($normalizedDocumentName, 'kip')) {
                        $documentKind = 'kip';
                    } elseif (str_contains($normalizedDocumentName, 'pip') || str_contains($normalizedDocumentName, 'pkh')) {
                        $documentKind = 'aid';
                    }
                @endphp
                <button type="button" class="pmb-document-chip" data-kind="{{ $documentKind }}" data-status="{{ $document->status_verifikasi }}" data-document-review data-document-name="{{ $documentName }}" data-document-status="{{ $documentStatusLabel }}" data-document-url="{{ route('pmb.documents.download', $document->id) }}" data-document-preview-url="{{ route('pmb.documents.preview', $document->id) }}" data-document-extension="{{ strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION)) }}" data-review-url="{{ route('admin.pmb.documents.verify', $document->id) }}" title="Klik untuk membuka dan meninjau berkas">
                    <i class="ti ti-file-text" aria-hidden="true"></i><span>{{ $document->requirement?->nama_dokumen ?? 'Berkas' }}</span><small>{{ $documentStatusLabel }}</small><i class="ti ti-chevron-right pmb-document-chevron" aria-hidden="true"></i>
                </button>
            @empty
                <small class="text-muted">Belum diunggah</small>
            @endforelse
            </div>
        </td>
        <td data-label="Pembayaran">
            @forelse($registration->payments as $payment)
                @php
                    $paidAmount = $payment->paidAmount();
                    $pendingAmount = $payment->pendingAmount();
                    $remainingAmount = $payment->remainingAmount();
                    [$payBadgeLabel, $payBadgeClass] = match($payment->status) {
                        'lunas' => ['Lunas', 'success'],
                        'ditolak' => ['Ditolak', 'danger'],
                        'menunggu_verifikasi' => ['Menunggu verifikasi', 'warning'],
                        default => ['Belum lunas', 'secondary'],
                    };
                @endphp
                <div class="mb-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-1">
                        <strong>{{ ucfirst(str_replace('_', ' ', $payment->jenis_tagihan)) }}</strong>
                        <span class="badge bg-{{ $payBadgeClass }}-subtle text-{{ $payBadgeClass }}">{{ $payBadgeLabel }}</span>
                    </div>
                    <div class="border rounded p-2 bg-light small mb-2">
                        <div class="d-flex justify-content-between gap-2">
                            <span class="text-muted">Total Tagihan:</span>
                            <strong>Rp {{ number_format((float) $payment->nominal_tagihan, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between gap-2">
                            <span class="text-muted">Sudah Bayar:</span>
                            <strong class="text-success">Rp {{ number_format($paidAmount, 0, ',', '.') }}</strong>
                        </div>
                        @if($pendingAmount > 0)
                            <div class="d-flex justify-content-between gap-2">
                                <span class="text-muted">Menunggu Verifikasi:</span>
                                <strong class="text-warning-emphasis">Rp {{ number_format($pendingAmount, 0, ',', '.') }}</strong>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between gap-2 border-top pt-1 mt-1">
                            <span class="text-muted">Kurang / Sisa:</span>
                            <strong class="{{ $remainingAmount > 0 ? 'text-danger' : 'text-success' }}">Rp {{ number_format($remainingAmount, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    @if($payment->installments->isNotEmpty())
                        <div class="mt-2 border rounded p-2 bg-light-subtle">
                            @foreach($payment->installments as $installment)
                                <div class="mb-2 {{ $loop->last ? '' : 'pb-2 border-bottom' }}">
                                    <div class="small">
                                        <code>{{ $installment->nomor_kwitansi }}</code> · <strong>Rp {{ number_format((float) $installment->nominal_bayar, 0, ',', '.') }}</strong>
                                        <span class="badge bg-secondary-subtle text-secondary">{{ str_replace('_', ' ', ucfirst($installment->status)) }}</span>
                                    </div>
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        <a class="btn btn-outline-primary btn-xs py-0 px-2" href="{{ route('admin.pmb.installments.receipt', $installment->id) }}" target="_blank" rel="noopener">Kwitansi</a>
                                        @if($installment->file_bukti_bayar)
                                            <a class="btn btn-outline-secondary btn-xs py-0 px-2" href="{{ route('admin.pmb.installments.proof', $installment->id) }}" target="_blank" rel="noopener">Bukti</a>
                                        @endif
                                        @if($installment->status === 'menunggu_verifikasi')
                                            @can('pmb-payment-review')
                                                @foreach(['lunas' => 'Setujui', 'ditolak' => 'Tolak'] as $status => $label)
                                                    <form method="POST" action="{{ route('admin.pmb.installments.verify', $installment->id) }}" data-ajax-form class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="{{ $status }}">
                                                        <button class="btn {{ $status === 'lunas' ? 'btn-success' : 'btn-outline-danger' }} btn-xs py-0 px-2" type="submit">{{ $label }}</button>
                                                    </form>
                                                @endforeach
                                            @endcan
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        @if($payment->file_bukti_bayar)
                            <div class="mt-2"><a href="{{ route('pmb.payments.download', $payment->id) }}">Unduh bukti bayar</a></div>
                        @endif
                        @if($payment->status === 'menunggu_verifikasi')
                            @can('pmb-payment-review')
                                <div class="d-flex gap-1 mt-2">
                                    @foreach(['lunas' => 'Setujui', 'ditolak' => 'Tolak'] as $status => $label)
                                        <form method="POST" action="{{ route('admin.pmb.payments.verify', $payment->id) }}" data-ajax-form>
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $status }}">
                                            <button class="btn {{ $status === 'lunas' ? 'btn-success' : 'btn-outline-danger' }} btn-sm" type="submit">{{ $label }}</button>
                                        </form>
                                    @endforeach
                                </div>
                            @endcan
                        @endif
                    @endif
                </div>
            @empty
                <span class="text-muted">Belum ada tagihan</span>
            @endforelse
        </td>
        <td class="text-nowrap" data-label="Aksi">
            <div class="d-flex flex-wrap gap-1">
                @if(auth()->user()->can('pmb-access') || auth()->user()->can('pmb-manage') || auth()->user()->can('pmb-registration-manage'))
                    @if($registration->candidate_id)
                        <a href="{{ route('pmb.index', ['act_as_candidate' => $registration->candidate_id]) }}" class="btn btn-sm btn-light-success text-success" title="Login / berperan sebagai mahasiswa ini di menu PMB">
                            <i class="ti ti-login"></i> Masuk sbg Mhs
                        </a>
                    @endif
                @endif
                @can('pmb-registration-manage')
                    <button type="button" class="btn btn-sm btn-light-info text-info" data-pmb-assign-referral data-assign-url="{{ route('admin.pmb.registrations.referral', $registration->id) }}" data-student-name="{{ $registration->candidate?->nama_mahasiswa }}" data-current-referral="{{ $registration->referral_id ? (string) $registration->referral_id : '' }}" data-referral-options="{{ json_encode($referralOptions) }}" title="Ubah plotting marketing mahasiswa ini">
                        <i class="ti ti-arrows-exchange"></i> Plotting Marketing
                    </button>
                    <button type="button" class="btn btn-sm btn-light-primary text-primary" data-pmb-edit data-update-url="{{ route('admin.pmb.registrations.update', $registration->id) }}" data-payload="{{ json_encode(['record' => ['nama_mahasiswa' => $registration->candidate?->nama_mahasiswa, 'nik' => $registration->candidate?->nik, 'jenis_kelamin' => $registration->candidate?->jenis_kelamin, 'handphone' => $registration->candidate?->handphone, 'desil' => $registration->candidate?->desil, 'referral_id' => $registration->referral_id ? (string) $registration->referral_id : '', 'status' => $registration->status], 'options' => ['referral_id' => $referralOptions]]) }}"><i class="ti ti-edit"></i> Edit</button>
                    <button type="button" class="btn btn-sm btn-light-danger text-danger" data-pmb-delete data-delete-url="{{ route('admin.pmb.registrations.destroy', $registration->id) }}"><i class="ti ti-trash"></i> Hapus</button>
                @else
                    @unless(auth()->user()->can('pmb-access') || auth()->user()->can('pmb-manage'))
                        <span class="text-muted">—</span>
                    @endunless
                @endcan
            </div>
        </td>
    </tr>
@endforeach
