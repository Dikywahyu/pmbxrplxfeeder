{{-- Roadmap Setting Periode Baru --}}
<div class="card border-0 shadow-sm mb-4 pmb-roadmap-banner overflow-hidden">
    <div class="card-body p-4 position-relative" style="z-index:1">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="d-flex align-items-center gap-3">
                <span class="pmb-roadmap-badge-icon"><i class="ti ti-route"></i></span>
                <div>
                    <h5 class="mb-1 fw-bold">Roadmap Setting Penambahan Periode Baru</h5>
                    <p class="text-muted small mb-0">Ikuti alur berkelanjutan di bawah ini tanpa perlu berpindah-pindah menu.</p>
                </div>
            </div>
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2"><i class="ti ti-sparkles me-1"></i>Alur Terpadu</span>
        </div>
        <div class="row g-2">
            <div class="col-12 col-sm-6 col-lg-3">
                <button type="button" class="pmb-roadmap-step is-active w-100 text-start p-3 rounded-3 border-0" data-wizard-jump="1">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="pmb-step-pill">1. Info Periode</span>
                        <i class="ti ti-calendar-plus text-primary fs-5"></i>
                    </div>
                    <div class="small text-muted">Tentukan nama periode, tanggal mulai &amp; selesai, serta status aktif.</div>
                </button>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <button type="button" class="pmb-roadmap-step is-optional w-100 text-start p-3 rounded-3 border-0" data-wizard-jump="2">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="pmb-step-pill">2. Buka Jalur</span>
                        <i class="ti ti-door-enter text-info fs-5"></i>
                    </div>
                    <div class="small text-muted">Pilih &amp; buka jalur pendaftaran langsung (tetap bisa dibuka tanpa biaya).</div>
                </button>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <button type="button" class="pmb-roadmap-step is-optional w-100 text-start p-3 rounded-3 border-0" data-wizard-jump="3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="pmb-step-pill">3. Biaya (Opsional)</span>
                        <i class="ti ti-cash-banknote text-success fs-5"></i>
                    </div>
                    <div class="small text-muted">Atur biaya pendaftaran &amp; SPP per prodi sekarang atau lewati untuk nanti.</div>
                </button>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="pmb-roadmap-step is-done h-100 p-3 rounded-3">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="pmb-step-pill">4. Siap Ditempati</span>
                        <i class="ti ti-rocket text-success fs-5"></i>
                    </div>
                    <div class="small text-muted">Pendaftar &amp; marketing langsung dapat mendaftar di jalur yang dibuka.</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Wizard Kolom Berkelanjutan: Tambah Periode Baru --}}
<div class="card border-0 shadow-sm mb-4 overflow-hidden">
    <div class="card-header bg-transparent border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="card-title mb-0 fw-bold"><i class="ti ti-wand me-2 text-primary"></i>Tambah Periode Baru (Kolom Berkelanjutan)</h5>
            <small class="text-muted">Lengkapi kolom secara berurutan atau langsung simpan setelah membuka jalur.</small>
        </div>
        <div class="d-flex align-items-center gap-1" id="pmb-wizard-pills">
            <button type="button" class="btn btn-sm btn-primary rounded-pill px-3" data-wizard-jump="1">1. Periode</button>
            <i class="ti ti-chevron-right text-muted"></i>
            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" data-wizard-jump="2">2. Jalur</button>
            <i class="ti ti-chevron-right text-muted"></i>
            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" data-wizard-jump="3">3. Biaya (Opsional)</button>
        </div>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.pmb.periods.wizard') }}" data-ajax-form id="pmb-period-wizard-form">
            @csrf

            {{-- Langkah 1: Info Periode --}}
            <div class="pmb-wizard-panel" data-wizard-step="1">
                <div class="p-3 rounded-3 bg-light border mb-3">
                    <h6 class="fw-bold text-primary mb-3"><i class="ti ti-calendar-event me-1"></i> Langkah 1: Informasi Dasar Periode</h6>
                    <div class="row g-3">
                        <div class="col-12 col-lg-5">
                            <label class="form-label fw-semibold" for="wizard-nama-periode">Nama periode <span class="text-danger">*</span></label>
                            <input class="form-control" id="wizard-nama-periode" name="nama_periode" maxlength="255" placeholder="Contoh: PMB TA 2026/2027 Gelombang 1" required>
                        </div>
                        <div class="col-6 col-lg-3">
                            <label class="form-label fw-semibold" for="wizard-tanggal-mulai">Tanggal mulai <span class="text-danger">*</span></label>
                            <input class="form-control" id="wizard-tanggal-mulai" type="date" name="tanggal_mulai" required>
                        </div>
                        <div class="col-6 col-lg-3">
                            <label class="form-label fw-semibold" for="wizard-tanggal-selesai">Tanggal selesai <span class="text-danger">*</span></label>
                            <input class="form-control" id="wizard-tanggal-selesai" type="date" name="tanggal_selesai" required>
                        </div>
                        <div class="col-12 col-lg-1 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="wizard-period-active" checked>
                                <label class="form-check-label fw-semibold" for="wizard-period-active">Aktifkan</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="small text-muted"><i class="ti ti-info-circle me-1"></i>Tanggal mulai &amp; selesai akan otomatis disalin sebagai default jadwal jalur di langkah berikutnya.</span>
                    <button type="button" class="btn btn-primary rounded-pill px-4" data-wizard-next="2">
                        Lanjut ke Pilih &amp; Buka Jalur <i class="ti ti-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>

            {{-- Langkah 2: Buka Jalur Pendaftaran --}}
            <div class="pmb-wizard-panel d-none" data-wizard-step="2">
                <div class="p-3 rounded-3 bg-light border mb-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h6 class="fw-bold text-primary mb-1"><i class="ti ti-door-enter me-1"></i> Langkah 2: Buka Jalur Pendaftaran pada Periode Ini</h6>
                            <small class="text-muted">Centang jalur yang ingin dibuka. Jalur tetap dapat dibuka meskipun biaya belum ditetapkan.</small>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" id="wizard-select-all-paths"><i class="ti ti-checks me-1"></i>Pilih Semua Jalur</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" id="wizard-clear-all-paths">Kosongkan</button>
                        </div>
                    </div>

                    @if($paths->isEmpty())
                        <div class="alert alert-warning mb-0">Belum ada data jalur pendaftaran. Tambahkan jalur terlebih dahulu di menu Jalur Pendaftaran.</div>
                    @else
                        <div class="row g-3">
                            @foreach($paths as $idx => $path)
                                <div class="col-12 col-md-6">
                                    <div class="card border h-100 mb-0 shadow-none pmb-wizard-path-card">
                                        <div class="card-body p-3">
                                            <div class="form-check form-switch mb-2">
                                                <input class="form-check-input wizard-path-toggle" type="checkbox" id="wizard-path-{{ $path->id }}" name="schedules[{{ $idx }}][enabled]" value="1" data-path-id="{{ $path->id }}" data-path-name="{{ $path->nama_jalur }}">
                                                <input type="hidden" name="schedules[{{ $idx }}][path_id]" value="{{ $path->id }}">
                                                <label class="form-check-label fw-bold text-dark" for="wizard-path-{{ $path->id }}">{{ $path->nama_jalur }}</label>
                                            </div>
                                            <div class="row g-2 wizard-path-dates" style="opacity:.55">
                                                <div class="col-6">
                                                    <label class="form-label small mb-1">Tgl Buka</label>
                                                    <input type="date" class="form-control form-control-sm wizard-path-start" name="schedules[{{ $idx }}][tanggal_mulai]">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label small mb-1">Tgl Tutup</label>
                                                    <input type="date" class="form-control form-control-sm wizard-path-end" name="schedules[{{ $idx }}][tanggal_selesai]">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-wizard-jump="1"><i class="ti ti-arrow-left me-1"></i>Kembali</button>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-success rounded-pill px-4"><i class="ti ti-device-floppy me-1"></i>Simpan Periode &amp; Jalur (Tanpa Biaya Dulu)</button>
                        <button type="button" class="btn btn-primary rounded-pill px-4" data-wizard-next="3">Lanjut Atur Biaya (Opsional) <i class="ti ti-arrow-right ms-1"></i></button>
                    </div>
                </div>
            </div>

            {{-- Langkah 3: Atur Biaya Per Prodi (Opsional) --}}
            <div class="pmb-wizard-panel d-none" data-wizard-step="3">
                <div class="p-3 rounded-3 bg-light border mb-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h6 class="fw-bold text-primary mb-1"><i class="ti ti-cash-banknote me-1"></i> Langkah 3: Atur Biaya Pendaftaran &amp; SPP (Opsional)</h6>
                            <small class="text-muted">Biarkan kosong jika biaya belum ditetapkan. Anda dapat mengisinya nanti di menu Pengaturan Biaya.</small>
                        </div>
                    </div>

                    @if($paths->isNotEmpty() && $programs->isNotEmpty())
                        <div class="row g-2 align-items-end p-3 bg-white rounded-3 border mb-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold mb-1">Isi Cepat Nominal Pendaftaran (Rp)</label>
                                <input type="number" class="form-control form-control-sm" id="wizard-quick-reg-fee" min="0" step="1000" placeholder="Misal: 250000">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold mb-1">Isi Cepat Nominal SPP (Rp)</label>
                                <input type="number" class="form-control form-control-sm" id="wizard-quick-spp-fee" min="0" step="1000" placeholder="Misal: 3500000">
                            </div>
                            <div class="col-12 col-md-4">
                                <button type="button" class="btn btn-sm btn-outline-primary w-100" id="wizard-apply-quick-fee">
                                    <i class="ti ti-copy me-1"></i>Terapkan ke Semua Baris Tampil
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Filter Tampilan Jalur:</label>
                            <select class="form-select form-select-sm" id="wizard-fee-path-filter" style="max-width:320px">
                                <option value="selected">Hanya jalur yang dicentang di Langkah 2</option>
                                <option value="all">Semua jalur</option>
                            </select>
                        </div>

                        <div class="table-responsive bg-white rounded-3 border" style="max-height:360px;overflow-y:auto">
                            <table class="table table-sm table-hover align-middle mb-0">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Jalur</th>
                                        <th>Program Studi</th>
                                        <th style="width:180px">Biaya Daftar (Rp)</th>
                                        <th style="width:180px">Biaya SPP (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $feeIdx = 0; @endphp
                                    @foreach($paths as $path)
                                        @foreach($programs as $program)
                                            <tr class="wizard-fee-row" data-path-id="{{ $path->id }}">
                                                <td><span class="badge bg-primary-subtle text-primary">{{ $path->nama_jalur }}</span></td>
                                                <td class="fw-semibold">{{ $program->nama_prodi }} <small class="text-muted">({{ $program->jenjang }})</small></td>
                                                <td>
                                                    <input type="hidden" name="fees[{{ $feeIdx }}][path_id]" value="{{ $path->id }}">
                                                    <input type="hidden" name="fees[{{ $feeIdx }}][program_id]" value="{{ $program->id }}">
                                                    <input type="number" class="form-control form-control-sm wizard-fee-reg" name="fees[{{ $feeIdx }}][nominal_pendaftaran]" min="0" step="1000" placeholder="Kosongkan jika belum">
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control form-control-sm wizard-fee-spp" name="fees[{{ $feeIdx }}][nominal_spp]" min="0" step="1000" placeholder="Kosongkan jika belum">
                                                </td>
                                            </tr>
                                            @php $feeIdx++; @endphp
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">Program studi atau jalur belum tersedia. Anda tetap dapat menyimpan periode sekarang.</div>
                    @endif
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-wizard-jump="2"><i class="ti ti-arrow-left me-1"></i>Kembali ke Jalur</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="ti ti-check me-1"></i>Simpan Semua Pengaturan Periode</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Daftar Periode PMB --}}
<div class="card border-0 shadow-sm mb-0">
    <div class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="card-title mb-0 fw-bold"><i class="ti ti-list me-2 text-primary"></i>Daftar Periode Pendaftaran</h5>
            <small class="text-muted">Kelola periode yang telah dibuat, jalur terbuka, dan status aktifnya.</small>
        </div>
        <span class="badge bg-primary-subtle text-primary rounded-pill px-3">{{ $periods->count() }} Periode</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle w-100 pmb-data-table">
                <thead class="table-light">
                    <tr>
                        <th>Nama periode</th>
                        <th>Rentang tanggal</th>
                        <th>Jalur dibuka</th>
                        <th>Tarif prodi</th>
                        <th>Status</th>
                        <th class="text-end" data-orderable="false" data-searchable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($periods as $period)
                        @php
                            $periodSchedules = ($schedulesByPeriod[$period->id] ?? collect())->where('is_active', true);
                            $periodFeesCount = ($feesByPeriod[$period->id] ?? collect())->count();
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $period->nama_periode }}</td>
                            <td>{{ $period->tanggal_mulai->format('d/m/Y') }} – {{ $period->tanggal_selesai->format('d/m/Y') }}</td>
                            <td>
                                @if($periodSchedules->isNotEmpty())
                                    @foreach($periodSchedules as $sched)
                                        <span class="badge bg-info-subtle text-info me-1 mb-1">{{ $sched->path?->nama_jalur }}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted small">Belum ada jalur dibuka</span>
                                @endif
                            </td>
                            <td>
                                @if($periodFeesCount > 0)
                                    <span class="badge bg-success-subtle text-success">{{ $periodFeesCount }} tarif prodi</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning">Menunggu penetapan</span>
                                @endif
                            </td>
                            <td><span class="badge {{ $period->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">{{ $period->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.pmb.section', ['section' => 'fees']) }}" class="btn btn-sm btn-light-info text-info" title="Atur Jadwal &amp; Biaya"><i class="ti ti-calendar-dollar"></i> Jadwal &amp; Biaya</a>
                                <button type="button" class="btn btn-sm btn-light-primary text-primary" data-pmb-edit data-update-url="{{ route('admin.pmb.periods.update', $period->id) }}" data-payload="{{ json_encode(['record' => ['nama_periode' => $period->nama_periode, 'tanggal_mulai' => $period->tanggal_mulai->format('Y-m-d'), 'tanggal_selesai' => $period->tanggal_selesai->format('Y-m-d'), 'is_active' => $period->is_active ? '1' : '0']]) }}"><i class="ti ti-edit"></i> Edit</button>
                                <button type="button" class="btn btn-sm btn-light-danger text-danger" data-pmb-delete data-delete-url="{{ route('admin.pmb.periods.destroy', $period->id) }}"><i class="ti ti-trash"></i> Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
