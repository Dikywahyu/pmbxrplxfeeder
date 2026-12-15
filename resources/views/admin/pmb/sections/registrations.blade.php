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
        <div class="card border mb-0">
            <div class="card-header bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Daftar calon mahasiswa (sudah memilih jalur)</h5>
                <span class="badge bg-primary-subtle text-primary">{{ $registrations->count() }} pendaftaran</span>
            </div>
            <div class="card-body">
                <div class="table-responsive pmb-registrations-responsive">
                    <table class="table table-sm table-hover align-middle w-100 pmb-data-table">
                        <thead class="table-light">
                            <tr>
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
                @endphp
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle w-100 pmb-data-table">
                        <thead class="table-light">
                            <tr>
                                <th>Nama &amp; Akun</th>
                                <th>NIK &amp; Kontak</th>
                                <th>Kelengkapan Data Diri</th>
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
                                        @if(auth()->user()->can('pmb-access') || auth()->user()->can('pmb-manage') || auth()->user()->can('pmb-registration-manage'))
                                            <a href="{{ route('pmb.index', ['act_as_candidate' => $cand->id]) }}" class="btn btn-sm btn-light-success text-success" title="Login / berperan sebagai mahasiswa ini di menu PMB">
                                                <i class="ti ti-login me-1"></i>Masuk sbg Mhs
                                            </a>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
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
