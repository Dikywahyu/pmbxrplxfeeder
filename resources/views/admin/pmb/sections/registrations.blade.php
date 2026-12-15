@php
    $totalRegs = $registrations->count();
    $viaMarketingCount = $registrations->whereNotNull('referral_id')->count();
    $mandiriCount = $registrations->whereNull('referral_id')->count();
    $acceptedCount = $registrations->whereIn('status', ['lulus', 'diterima'])->count();
    $paidCount = $registrations->filter(fn($r) => $r->payments->contains(fn($p) => $p->status === 'lunas'))->count();
@endphp

{{-- Widget Ringkasan Data Pendaftar --}}
<div class="row g-3 mb-4" id="pmb-reg-summary-widgets">
    <div class="col-6 col-md-4 col-xl">
        <div class="card pmb-stat-card pmb-stat-blue mb-0">
            <div class="card-body position-relative" style="z-index:1">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="pmb-stat-label">Total Pendaftar</span>
                    <span class="pmb-stat-icon"><i class="ti ti-users"></i></span>
                </div>
                <h3 class="mb-0" data-reg-stat="total">{{ $totalRegs }}</h3>
                <small>Sesuai filter aktif</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card pmb-stat-card pmb-stat-cyan mb-0">
            <div class="card-body position-relative" style="z-index:1">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="pmb-stat-label">Via Marketing</span>
                    <span class="pmb-stat-icon"><i class="ti ti-speakerphone"></i></span>
                </div>
                <h3 class="mb-0" data-reg-stat="marketing">{{ $viaMarketingCount }}</h3>
                <small>Memiliki referral marketing</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card pmb-stat-card pmb-stat-amber mb-0">
            <div class="card-body position-relative" style="z-index:1">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="pmb-stat-label">Jalur Mandiri</span>
                    <span class="pmb-stat-icon"><i class="ti ti-user-circle"></i></span>
                </div>
                <h3 class="mb-0" data-reg-stat="mandiri">{{ $mandiriCount }}</h3>
                <small>Belum plotting marketing</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-6 col-xl">
        <div class="card pmb-stat-card pmb-stat-green mb-0">
            <div class="card-body position-relative" style="z-index:1">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="pmb-stat-label">Lulus / Diterima</span>
                    <span class="pmb-stat-icon"><i class="ti ti-award"></i></span>
                </div>
                <h3 class="mb-0" data-reg-stat="accepted">{{ $acceptedCount }}</h3>
                <small>Lolos seleksi</small>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl">
        <div class="card pmb-stat-card pmb-stat-violet mb-0">
            <div class="card-body position-relative" style="z-index:1">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="pmb-stat-label">Pembayaran Lunas</span>
                    <span class="pmb-stat-icon"><i class="ti ti-cash"></i></span>
                </div>
                <h3 class="mb-0" data-reg-stat="paid">{{ $paidCount }}</h3>
                <small>Tagihan terverifikasi</small>
            </div>
        </div>
    </div>
</div>

<ul class="nav nav-pills pmb-fee-tabs gap-2 mb-3" id="pmb-registrations-tabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="pmb-reg-list-tab" data-bs-toggle="pill" data-bs-target="#pmb-reg-list-pane" type="button" role="tab">
            <i class="ti ti-clipboard-list me-1"></i>Daftar Pendaftar (Sudah Pilih Jalur)
            <span class="badge bg-white text-primary ms-1">{{ $registrations->count() }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="pmb-candidate-profiles-tab" data-bs-toggle="pill" data-bs-target="#pmb-candidate-profiles-pane" type="button" role="tab">
            <i class="ti ti-user-edit me-1"></i>User Sudah Isi Data Diri
            <span class="badge bg-white text-primary ms-1">{{ ($candidates ?? collect())->count() }}</span>
        </button>
    </li>
</ul>

<div class="tab-content" id="pmb-registrations-tab-content">
    <div class="tab-pane fade show active" id="pmb-reg-list-pane" role="tabpanel" aria-labelledby="pmb-reg-list-tab">
        {{-- Panel Filter Multi-Kriteria --}}
        <div class="card border shadow-none bg-light mb-3">
            <div class="card-body p-3">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-sm-6 col-lg">
                        <label class="form-label small fw-semibold mb-1" for="filter-reg-period">Filter Periode</label>
                        <select class="form-select form-select-sm" id="filter-reg-period">
                            <option value="">Semua Periode</option>
                            @foreach(($periods ?? collect()) as $p)
                                <option value="{{ $p->id }}">{{ $p->nama_periode }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-lg">
                        <label class="form-label small fw-semibold mb-1" for="filter-reg-path">Filter Jalur</label>
                        <select class="form-select form-select-sm" id="filter-reg-path">
                            <option value="">Semua Jalur</option>
                            @foreach(($paths ?? collect()) as $pt)
                                <option value="{{ $pt->id }}">{{ $pt->nama_jalur }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-lg">
                        <label class="form-label small fw-semibold mb-1" for="filter-reg-program">Filter Program Studi</label>
                        <select class="form-select form-select-sm" id="filter-reg-program">
                            <option value="">Semua Prodi</option>
                            @foreach(($programs ?? collect()) as $pr)
                                <option value="{{ $pr->id }}">{{ $pr->nama_prodi }} ({{ $pr->jenjang }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-lg">
                        <label class="form-label small fw-semibold mb-1" for="filter-reg-referral">Filter Marketing</label>
                        <select class="form-select form-select-sm" id="filter-reg-referral">
                            <option value="">Semua Marketing</option>
                            <option value="none">Tanpa Marketing / Mandiri</option>
                            @foreach(($referrals ?? collect()) as $ref)
                                <option value="{{ $ref->id }}">{{ $ref->kode_referral }} — {{ $ref->owner?->name ?? $ref->marketing_name ?? 'Marketing' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-lg-auto">
                        <button type="button" class="btn btn-sm btn-outline-secondary w-100" id="filter-reg-reset">
                            <i class="ti ti-refresh me-1"></i>Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bar Aksi Plotting Marketing Masal --}}
        @can('pmb-registration-manage')
            <div class="card border-info bg-info-subtle mb-3 d-none" id="pmb-bulk-referral-bar">
                <div class="card-body p-3">
                    <form id="pmb-bulk-referral-form" method="POST" action="{{ route('admin.pmb.registrations.bulk-referral') }}" class="row g-2 align-items-center">
                        @csrf
                        <div class="col-12 col-md-auto">
                            <span class="badge bg-info text-white rounded-pill px-3 py-2" id="pmb-bulk-selected-count">0 pendaftar dipilih</span>
                        </div>
                        <div class="col-12 col-md">
                            <select class="form-select form-select-sm" name="referral_id" id="pmb-bulk-referral-select">
                                <option value="">Tanpa Referral / Mandiri</option>
                                @foreach(($referrals ?? collect()) as $ref)
                                    <option value="{{ $ref->id }}">{{ $ref->owner?->name ?? $ref->marketing_name ?? 'Marketing' }}{{ $ref->whatsapp ? ' — ' . $ref->whatsapp : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-auto">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="apply_marketing_spp" value="1" id="pmb-bulk-apply-spp" checked>
                                <label class="form-check-label small fw-semibold" for="pmb-bulk-apply-spp">Terapkan SPP khusus marketing</label>
                            </div>
                        </div>
                        <div class="col-12 col-md-auto">
                            <button type="submit" class="btn btn-sm btn-info text-white fw-semibold px-3">
                                <i class="ti ti-arrows-exchange me-1"></i>Terapkan Plotting Masal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endcan

        <div class="card border mb-0">
            <div class="card-header bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Daftar calon mahasiswa (sudah memilih jalur)</h5>
                <span class="badge bg-primary-subtle text-primary">{{ $registrations->count() }} pendaftaran</span>
            </div>
            <div class="card-body">
                <div class="table-responsive pmb-registrations-responsive">
                    <table class="table table-sm table-hover align-middle w-100 pmb-data-table" id="pmb-reg-table">
                        <thead class="table-light">
                            <tr>
                                @can('pmb-registration-manage')
                                    <th class="text-center" style="width:36px" data-orderable="false" data-searchable="false">
                                        <input type="checkbox" class="form-check-input" id="pmb-reg-select-all" aria-label="Pilih semua pendaftar">
                                    </th>
                                @endcan
                                <th>Pendaftar</th>
                                <th>Periode / Jalur / Prodi</th>
                                <th>Status seleksi</th>
                                <th>Berkas</th>
                                <th>Pembayaran</th>
                                <th data-orderable="false" data-searchable="false">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="registrations-list">
                            @include('admin.pmb.partials.registrations', ['registrations' => $registrations, 'referrals' => $referrals ?? collect()])
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="pmb-candidate-profiles-pane" role="tabpanel" aria-labelledby="pmb-candidate-profiles-tab">
        <div class="card border mb-0">
            <div class="card-header bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="card-title mb-0">User yang telah mengisi data diri</h5>
                    <small class="text-muted">Menampilkan seluruh user/calon mahasiswa yang sudah menyimpan biodata, termasuk yang belum memilih jalur pendaftaran.</small>
                </div>
                <span class="badge bg-info-subtle text-info">{{ ($candidates ?? collect())->count() }} user</span>
            </div>
            <div class="card-body">
                @php
                    $profileRequiredFields = ['nama_mahasiswa', 'nik', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'handphone', 'jalan', 'kelurahan'];
                    $candReferralOptions = ($referrals ?? collect())->map(fn($ref) => [
                        (string) $ref->id,
                        ($ref->owner?->name ?? $ref->marketing_name ?? 'Marketing') . ($ref->whatsapp ? ' — ' . $ref->whatsapp : '')
                    ])->prepend(['', 'Tanpa Referral / Mandiri'])->values();
                @endphp
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle w-100 pmb-data-table">
                        <thead class="table-light">
                            <tr>
                                <th>Nama &amp; Akun</th>
                                <th>NIK &amp; Kontak</th>
                                <th>Kelengkapan Data Diri</th>
                                <th>Marketing &amp; Sumber Input</th>
                                <th>Status Pendaftaran</th>
                                <th>Terakhir Diperbarui</th>
                                <th class="text-end" data-orderable="false" data-searchable="false">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(($candidates ?? collect()) as $cand)
                                @php
                                    $filledCount = collect($profileRequiredFields)->filter(fn($f) => filled($cand->{$f}))->count();
                                    $totalFields = count($profileRequiredFields);
                                    $isProfileFull = $filledCount === $totalFields;
                                    $latestReg = $cand->registrations->first();
                                    $effectiveReferral = $latestReg?->referral ?? $cand->referral;
                                    $effectiveReferralId = $latestReg?->referral_id ?? $cand->referral_id;
                                    $isInputByMarketing = $latestReg && $latestReg->inputBy && (int) $latestReg->input_by !== (int) $cand->user_id;
                                    $candAssignUrl = route('admin.pmb.candidates.referral', $cand->id);
                                @endphp
                                <tr>
                                    <td>
                                        <strong>{{ $cand->nama_mahasiswa ?: 'Belum diisi' }}</strong><br>
                                        <small class="text-muted">
                                            <i class="ti ti-mail me-1"></i>{{ $cand->user?->email ?? $cand->email ?? 'Belum ada email akun' }}
                                        </small>
                                        @if($cand->user && $cand->user->name !== $cand->nama_mahasiswa)
                                            <br><small class="text-muted">Akun: {{ $cand->user->name }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="small d-block">NIK: <strong>{{ $cand->nik ?: 'Belum diisi' }}</strong></span>
                                        <small class="text-muted">HP: {{ $cand->handphone ?: 'Belum diisi' }}</small>
                                    </td>
                                    <td>
                                        @if($isProfileFull)
                                            <span class="badge bg-success-subtle text-success"><i class="ti ti-circle-check me-1"></i>Lengkap ({{ $filledCount }}/{{ $totalFields }})</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning"><i class="ti ti-clock me-1"></i>Sebagian ({{ $filledCount }}/{{ $totalFields }})</span>
                                        @endif
                                    </td>
                                    <td>
                                        @can('pmb-registration-manage')
                                            <button type="button"
                                                class="btn btn-sm p-0 border-0 bg-transparent text-start"
                                                data-pmb-assign-referral
                                                data-assign-url="{{ $candAssignUrl }}"
                                                data-student-name="{{ $cand->nama_mahasiswa }}"
                                                data-current-referral="{{ $effectiveReferralId ? (string) $effectiveReferralId : '' }}"
                                                data-referral-options="{{ json_encode($candReferralOptions) }}"
                                                title="Klik untuk plotting atau menghapus marketing">
                                                @if($effectiveReferral)
                                                    <span class="badge bg-info-subtle text-info">
                                                        <i class="ti ti-speakerphone me-1"></i>{{ $effectiveReferral->kode_referral }} ({{ $effectiveReferral->owner?->name ?? $effectiveReferral->marketing_name ?? 'Marketing' }})
                                                        <i class="ti ti-edit ms-1"></i>
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-primary border border-primary-subtle">
                                                        Mandiri / Tanpa Marketing <i class="ti ti-edit ms-1"></i>
                                                    </span>
                                                @endif
                                            </button>
                                        @else
                                            @if($effectiveReferral)
                                                <span class="badge bg-info-subtle text-info">
                                                    <i class="ti ti-speakerphone me-1"></i>{{ $effectiveReferral->kode_referral }} ({{ $effectiveReferral->owner?->name ?? $effectiveReferral->marketing_name ?? 'Marketing' }})
                                                </span>
                                            @else
                                                <span class="badge bg-light text-muted border">Mandiri / Tanpa Marketing</span>
                                            @endif
                                        @endcan
                                        @if($isInputByMarketing)
                                            <div class="mt-1">
                                                <span class="badge bg-warning-subtle text-warning"><i class="ti ti-user-plus me-1"></i>Diinput oleh: {{ $latestReg->inputBy->name }}</span>
                                            </div>
                                        @endif
                                        @if(!$cand->user_id && $cand->claim)
                                            <div class="mt-1">
                                                <span class="badge bg-secondary-subtle text-secondary"><i class="ti ti-link me-1"></i>Belum diklaim mahasiswa</span>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($latestReg)
                                            <span class="badge bg-primary-subtle text-primary"><i class="ti ti-check me-1"></i>Sudah Mendaftar</span>
                                            <div class="small text-muted mt-1">{{ $latestReg->nomor_pendaftaran }} · {{ $latestReg->path?->nama_jalur ?? '-' }}</div>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary"><i class="ti ti-hourglass me-1"></i>Belum Pilih Jalur</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $cand->updated_at ? $cand->updated_at->format('d/m/Y H:i') : '-' }}</small>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                            @can('pmb-registration-manage')
                                                <button type="button" class="pmb-mini-btn pmb-mini-info" data-pmb-assign-referral data-assign-url="{{ $candAssignUrl }}" data-student-name="{{ $cand->nama_mahasiswa }}" data-current-referral="{{ $effectiveReferralId ? (string) $effectiveReferralId : '' }}" data-referral-options="{{ json_encode($candReferralOptions) }}" title="Plotting atau alihkan ke marketing">
                                                    <i class="ti ti-arrows-exchange"></i><span>Plotting</span>
                                                </button>
                                                @if($effectiveReferralId)
                                                    <button type="button" class="pmb-mini-btn pmb-mini-warn" data-pmb-clear-referral data-assign-url="{{ $candAssignUrl }}" data-student-name="{{ $cand->nama_mahasiswa }}" title="Tiadakan / hapus marketing (jadikan Mandiri)">
                                                        <i class="ti ti-user-off"></i><span>Tiadakan</span>
                                                    </button>
                                                @endif
                                            @endcan
                                            @if(auth()->user()->can('pmb-access') || auth()->user()->can('pmb-manage') || auth()->user()->can('pmb-registration-manage'))
                                                <a href="{{ route('pmb.index', ['act_as_candidate' => $cand->id]) }}" class="pmb-mini-btn pmb-mini-success text-decoration-none" title="Login / berperan sebagai mahasiswa ini di menu PMB">
                                                    <i class="ti ti-login"></i><span>Masuk</span>
                                                </a>
                                            @endif
                                            @can('pmb-registration-manage')
                                                <button type="button" class="pmb-mini-btn pmb-mini-danger" data-pmb-delete data-delete-url="{{ route('admin.pmb.candidates.destroy', $cand->id) }}" title="Hapus data diri calon mahasiswa" aria-label="Hapus">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
