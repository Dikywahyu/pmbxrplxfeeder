<div class="card border shadow-sm mb-4">
    <div class="card-body py-3">
        <form class="row g-2 align-items-end" data-overview-filter-form>
            <div class="col-12 col-md-4">
                <label class="form-label small fw-semibold mb-1" for="overview-filter-period">Filter Periode</label>
                <select class="form-select form-select-sm" id="overview-filter-period" name="period_id">
                    <option value="">Semua Periode</option>
                    @foreach($periods ?? [] as $period)
                        <option value="{{ $period->id }}" @selected((int) ($periodId ?? 0) === (int) $period->id)>{{ $period->nama_periode }}{{ $period->is_active ? ' (Aktif)' : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label small fw-semibold mb-1" for="overview-filter-path">Filter Jalur Pendaftaran</label>
                <select class="form-select form-select-sm" id="overview-filter-path" name="path_id">
                    <option value="">Semua Jalur</option>
                    @foreach($paths ?? [] as $path)
                        <option value="{{ $path->id }}" @selected((int) ($pathId ?? 0) === (int) $path->id)>{{ $path->nama_jalur }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-3"><i class="ti ti-filter me-1"></i>Terapkan Filter</button>
                @if(!empty($periodId) || !empty($pathId))
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-overview-filter-reset><i class="ti ti-rotate me-1"></i>Reset</button>
                @endif
            </div>
        </form>
    </div>
</div>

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

@php($totalProdiRegistrations = collect($programStats ?? [])->sum('total_pendaftar'))
@php($totalProdiAccepted = collect($programStats ?? [])->sum('lulus_diterima'))
@php($totalProdiRevenue = collect($programStats ?? [])->sum('total_terverifikasi'))
@php($unregisteredCount = (int) ($candidateProfilesWithoutRegistrationCount ?? 0))
@php($grandTotalWithUnregistered = $totalProdiRegistrations + ((!empty($periodId) || !empty($pathId)) ? 0 : $unregisteredCount))

<div class="row g-4 mb-4">
    <div class="col-12 col-xl-5">
        <div class="card pmb-overview-chart h-100 mb-0">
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
    </div>
    <div class="col-12 col-xl-7">
        <div class="card pmb-overview-chart h-100 mb-0">
            <div class="card-header px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-3">
                    <span class="pmb-stat-icon bg-success-subtle text-success rounded-3 d-grid" style="width:42px;height:42px;place-items:center"><i class="ti ti-chart-bar fs-5"></i></span>
                    <div>
                        <h5 class="card-title mb-1">Diagram Perolehan Setiap Prodi</h5>
                        <p class="text-muted small mb-0">Perbandingan total pendaftar dan lulus/diterima per program studi.</p>
                    </div>
                </div>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                    {{ $totalProdiRegistrations }} Pendaftar · Rp {{ number_format($totalProdiRevenue, 0, ',', '.') }}
                </span>
            </div>
            <div class="card-body px-4 py-3"><div id="pmb-overview-prodi-chart"></div></div>
        </div>
    </div>
</div>

<div class="card border shadow-sm mb-0">
    <div class="card-header bg-transparent px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-3">
            <span class="pmb-stat-icon bg-warning-subtle text-warning rounded-3 d-grid" style="width:42px;height:42px;place-items:center"><i class="ti ti-school fs-5"></i></span>
            <div>
                <h5 class="card-title mb-1">Perolehan Setiap Program Studi</h5>
                <p class="text-muted small mb-0">Rincian jumlah pendaftar, kelulusan, dan pembayaran terverifikasi berdasarkan filter periode &amp; jalur.</p>
            </div>
        </div>
        <span class="badge bg-light text-dark border rounded-pill px-3 py-2">{{ collect($programStats ?? [])->count() }} Program Studi</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Program Studi</th>
                        <th class="text-center">Jenjang</th>
                        <th>Detail Per Jalur</th>
                        <th class="text-end">Total Pendaftar</th>
                        <th class="text-end">Lulus / Diterima</th>
                        <th style="min-width: 170px;">Porsi Perolehan</th>
                        <th class="text-end pe-4">Pembayaran Terverifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($programStats ?? [] as $prodi)
                        @php($sharePct = $grandTotalWithUnregistered > 0 ? round(($prodi['total_pendaftar'] / $grandTotalWithUnregistered) * 100, 1) : 0)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-semibold text-dark">{{ $prodi['nama_prodi'] }}</div>
                                <small class="text-muted">Kode: {{ $prodi['kode_prodi'] }} @if(!$prodi['is_active']) <span class="badge bg-secondary-subtle text-secondary ms-1">Nonaktif</span> @endif</small>
                            </td>
                            <td class="text-center"><span class="badge bg-primary-subtle text-primary">{{ $prodi['jenjang'] }}</span></td>
                            <td>
                                @if(!empty($prodi['path_breakdown']))
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($prodi['path_breakdown'] as $pathStat)
                                            <span class="badge bg-light text-dark border fw-normal">
                                                <strong>{{ $pathStat['nama_jalur'] }}:</strong> {{ $pathStat['total'] }}
                                                @if($pathStat['lulus_diterima'] > 0)
                                                    <span class="text-success fw-semibold">(Lulus: {{ $pathStat['lulus_diterima'] }})</span>
                                                @endif
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="small text-muted">Belum ada pendaftar</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold">{{ number_format($prodi['total_pendaftar'], 0, ',', '.') }}</td>
                            <td class="text-end">
                                <span class="badge bg-success-subtle text-success fw-semibold">{{ number_format($prodi['lulus_diterima'], 0, ',', '.') }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $sharePct }}%;" aria-valuenow="{{ $sharePct }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <span class="small text-muted fw-semibold" style="min-width: 42px;">{{ $sharePct }}%</span>
                                </div>
                            </td>
                            <td class="text-end pe-4 fw-semibold text-success">Rp {{ number_format($prodi['total_terverifikasi'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data program studi.</td>
                        </tr>
                    @endforelse
                    @php($unregSharePct = (!empty($periodId) || !empty($pathId) || $grandTotalWithUnregistered === 0) ? 0 : round(($unregisteredCount / $grandTotalWithUnregistered) * 100, 1))
                    <tr class="table-warning">
                        <td class="ps-4">
                            <div class="fw-semibold text-dark">Baru Isi Data Diri (Belum Pilih Prodi &amp; Jalur)</div>
                            <small class="text-muted">
                                Calon mahasiswa sudah mengisi biodata, belum memilih periode/jalur/prodi.
                                <a href="{{ route('admin.pmb.section', ['section' => 'registrations']) }}" class="text-decoration-underline ms-1">Lihat daftar</a>
                            </small>
                        </td>
                        <td class="text-center"><span class="badge bg-warning-subtle text-warning-emphasis">-</span></td>
                        <td><span class="small text-muted">Belum memilih jalur</span></td>
                        <td class="text-end fw-bold">{{ number_format($unregisteredCount, 0, ',', '.') }}</td>
                        <td class="text-end"><span class="badge bg-secondary-subtle text-secondary">0</span></td>
                        <td>
                            @if(!empty($periodId) || !empty($pathId))
                                <span class="small text-muted">Global (non-filter)</span>
                            @else
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $unregSharePct }}%;" aria-valuenow="{{ $unregSharePct }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <span class="small text-muted fw-semibold" style="min-width: 42px;">{{ $unregSharePct }}%</span>
                                </div>
                            @endif
                        </td>
                        <td class="text-end pe-4 text-muted">Rp 0</td>
                    </tr>
                </tbody>
                @if(collect($programStats ?? [])->isNotEmpty())
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td class="ps-4" colspan="3">Total Keseluruhan @if(empty($periodId) && empty($pathId)) (Termasuk Belum Pilih Prodi) @endif</td>
                        <td class="text-end">{{ number_format($grandTotalWithUnregistered, 0, ',', '.') }}</td>
                        <td class="text-end text-success">{{ number_format($totalProdiAccepted, 0, ',', '.') }}</td>
                        <td>100%</td>
                        <td class="text-end pe-4 text-success">Rp {{ number_format($totalProdiRevenue, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
