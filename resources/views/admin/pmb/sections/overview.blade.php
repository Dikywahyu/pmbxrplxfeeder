<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card pmb-stat-card pmb-stat-blue mb-0"><div class="card-body position-relative" style="z-index:1">
            <div class="d-flex justify-content-between align-items-start mb-3"><span class="pmb-stat-label">Total pendaftar</span><span class="pmb-stat-icon"><i class="ti ti-users"></i></span></div>
            <h3 class="mb-1">{{ array_sum($registrationCounts->all()) }}</h3><small>Seluruh pendaftaran</small>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card pmb-stat-card pmb-stat-amber mb-0"><div class="card-body position-relative" style="z-index:1">
            <div class="d-flex justify-content-between align-items-start mb-3"><span class="pmb-stat-label">Verifikasi bayar</span><span class="pmb-stat-icon"><i class="ti ti-receipt"></i></span></div>
            <h3 class="mb-1">{{ $paymentCounts['menunggu_verifikasi'] ?? 0 }}</h3><small>Menunggu pemeriksaan</small>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card pmb-stat-card pmb-stat-cyan mb-0"><div class="card-body position-relative" style="z-index:1">
            <div class="d-flex justify-content-between align-items-start mb-3"><span class="pmb-stat-label">Sudah ujian</span><span class="pmb-stat-icon"><i class="ti ti-clipboard-check"></i></span></div>
            <h3 class="mb-1">{{ $registrationCounts['sudah_ujian'] ?? 0 }}</h3><small>Peserta menyelesaikan ujian</small>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card pmb-stat-card pmb-stat-green mb-0"><div class="card-body position-relative" style="z-index:1">
            <div class="d-flex justify-content-between align-items-start mb-3"><span class="pmb-stat-label">Lulus seleksi</span><span class="pmb-stat-icon"><i class="ti ti-award"></i></span></div>
            <h3 class="mb-1">{{ $registrationCounts['lulus'] ?? 0 }}</h3><small>Lulus tahap seleksi</small>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card pmb-stat-card pmb-stat-violet mb-0"><div class="card-body position-relative" style="z-index:1">
            <div class="d-flex justify-content-between align-items-start mb-3"><span class="pmb-stat-label">Diterima</span><span class="pmb-stat-icon"><i class="ti ti-school"></i></span></div>
            <h3 class="mb-1">{{ $registrationCounts['diterima'] ?? 0 }}</h3><small>Calon mahasiswa diterima</small>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card pmb-stat-card pmb-stat-red mb-0"><div class="card-body position-relative" style="z-index:1">
            <div class="d-flex justify-content-between align-items-start mb-3"><span class="pmb-stat-label">Ditolak / mundur</span><span class="pmb-stat-icon"><i class="ti ti-user-x"></i></span></div>
            <h3 class="mb-1">{{ ($registrationCounts['ditolak'] ?? 0) + ($registrationCounts['mundur'] ?? 0) }}</h3><small>Perlu tindak lanjut</small>
        </div></div>
    </div>
</div>

@can('pmb-manage')
<div class="card border-0 shadow-sm mb-4 pmb-roadmap-banner overflow-hidden">
    <div class="card-body p-4 position-relative" style="z-index:1">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="d-flex align-items-center gap-3">
                <span class="pmb-roadmap-badge-icon"><i class="ti ti-map-2"></i></span>
                <div>
                    <h5 class="mb-1 fw-bold">Roadmap Setup Periode Baru</h5>
                    <p class="text-muted small mb-0">Panduan alur pengaturan periode baru dari awal sampai siap menerima pendaftar (jalur bisa dibuka walau biaya belum ditetapkan).</p>
                </div>
            </div>
            <a href="{{ route('admin.pmb.section', ['section' => 'periods']) }}" class="btn btn-primary rounded-pill px-4">
                <i class="ti ti-wand me-1"></i> Buka Wizard Periode Baru
            </a>
        </div>
        <div class="row g-3">
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('admin.pmb.section', ['section' => 'periods']) }}" class="text-decoration-none">
                    <div class="pmb-roadmap-step {{ $activePeriod ? 'is-done' : 'is-pending' }} h-100 p-3 rounded-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="pmb-step-pill">Langkah 1</span>
                            <i class="ti {{ $activePeriod ? 'ti-circle-check-filled text-success' : 'ti-clock text-warning' }} fs-5"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Buat &amp; Aktifkan Periode</h6>
                        <p class="small text-muted mb-0">{{ $activePeriod ? 'Aktif: '.$activePeriod->nama_periode : 'Belum ada periode aktif' }}</p>
                    </div>
                </a>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('admin.pmb.section', ['section' => 'periods']) }}" class="text-decoration-none">
                    <div class="pmb-roadmap-step {{ $openSchedulesCount > 0 ? 'is-done' : 'is-pending' }} h-100 p-3 rounded-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="pmb-step-pill">Langkah 2</span>
                            <i class="ti {{ $openSchedulesCount > 0 ? 'ti-circle-check-filled text-success' : 'ti-clock text-warning' }} fs-5"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Buka Jalur Pendaftaran</h6>
                        <p class="small text-muted mb-0">{{ $openSchedulesCount }} jalur dibuka (tanpa wajib biaya dulu)</p>
                    </div>
                </a>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('admin.pmb.section', ['section' => 'fees']) }}" class="text-decoration-none">
                    <div class="pmb-roadmap-step {{ $configuredFeesCount > 0 ? 'is-done' : 'is-optional' }} h-100 p-3 rounded-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="pmb-step-pill">Langkah 3 (Opsional)</span>
                            <i class="ti {{ $configuredFeesCount > 0 ? 'ti-circle-check-filled text-success' : 'ti-coins text-info' }} fs-5"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Tetapkan Biaya &amp; SPP</h6>
                        <p class="small text-muted mb-0">{{ $configuredFeesCount }} tarif prodi diatur (bisa menyusul)</p>
                    </div>
                </a>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('admin.pmb.section', ['section' => 'requirements']) }}" class="text-decoration-none">
                    <div class="pmb-roadmap-step {{ $requirementsCount > 0 ? 'is-done' : 'is-optional' }} h-100 p-3 rounded-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="pmb-step-pill">Langkah 4</span>
                            <i class="ti {{ $requirementsCount > 0 ? 'ti-circle-check-filled text-success' : 'ti-file-text text-info' }} fs-5"></i>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark">Syarat Berkas &amp; Siap</h6>
                        <p class="small text-muted mb-0">{{ $requirementsCount }} persyaratan dokumen terdaftar</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endcan

<div class="card pmb-overview-chart mb-0">
    <div class="card-header px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-3">
            <span class="pmb-stat-icon bg-primary-subtle text-primary rounded-3 d-grid" style="width:42px;height:42px;place-items:center"><i class="ti ti-chart-donut-3 fs-5"></i></span>
            <div><h5 class="card-title mb-1">Perkembangan pendaftaran</h5><p class="text-muted small mb-0">Distribusi pendaftar di setiap tahap seleksi.</p></div>
        </div>
        <a href="{{ route('admin.pmb.section', ['section' => 'registrations']) }}" class="badge bg-info-subtle text-info text-decoration-none rounded-pill px-3 py-2">
            <i class="ti ti-user-edit me-1"></i>{{ $candidateProfilesCount ?? 0 }} User Isi Data Diri
            @if(($candidateProfilesWithoutRegistrationCount ?? 0) > 0)
                ({{ $candidateProfilesWithoutRegistrationCount }} belum pilih jalur)
            @endif
        </a>
    </div>
    <div class="card-body px-4 py-3"><div id="pmb-status-chart"></div></div>
</div>
