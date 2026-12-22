@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('dist/assets/libs/select2/dist/css/select2.min.css') }}">
<style>
    #pmb-student-portal { overflow-x: hidden; max-width: 100%; }
    #pmb-student-portal .card { max-width: 100%; overflow: hidden; border-radius: 1rem; }
    #pmb-student-portal .pmb-student-hero { position: relative; overflow: hidden; border: 0; border-radius: 1.15rem; background: linear-gradient(118deg, #2563eb 0%, #6366f1 50%, #ec4899 100%); box-shadow: 0 14px 32px rgba(79, 70, 229, .22); }
    #pmb-student-portal .pmb-student-hero::before,
    #pmb-student-portal .pmb-student-hero::after { position: absolute; content: ''; border: 1px solid rgba(255,255,255,.18); border-radius: 50%; pointer-events: none; }
    #pmb-student-portal .pmb-student-hero::before { width: 280px; height: 280px; right: 5%; top: -180px; }
    #pmb-student-portal .pmb-student-hero::after { width: 180px; height: 180px; right: -2%; bottom: -120px; background: rgba(255,255,255,.06); }
    #pmb-student-portal .pmb-hero-ornament { display: grid; width: 62px; height: 62px; flex: 0 0 62px; place-items: center; border: 1px solid rgba(255,255,255,.32); border-radius: 1.1rem; background: rgba(255,255,255,.16); color: #fff; font-size: 1.9rem; backdrop-filter: blur(6px); }
    #pmb-student-portal .pmb-acting-card { border: 1px solid #d6e4ff; background: linear-gradient(135deg, #f5f8ff 0%, #fff7fc 100%); }
    #pmb-student-portal .pmb-acting-banner { border: 0; background: linear-gradient(110deg, #0ea5e9, #6366f1); color: #fff; box-shadow: 0 10px 24px rgba(14, 165, 233, .22); }
    #pmb-student-portal .pmb-roadmap-card { border: 1px solid #e9eef8; background: linear-gradient(150deg, #ffffff 60%, #f7f9ff 100%); }
    #pmb-student-portal .pmb-roadmap-btn { transition: transform .16s ease, box-shadow .16s ease; min-width: 0; overflow-wrap: anywhere; }
    #pmb-student-portal .pmb-roadmap-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(31, 49, 81, .08); }
    #pmb-student-portal .pmb-path-card { border: 1px solid #e8edf6; transition: transform .18s ease, box-shadow .18s ease; }
    #pmb-student-portal .pmb-path-card:hover { transform: translateY(-3px); box-shadow: 0 12px 26px rgba(42, 65, 115, .1) !important; }
    #pmb-student-portal .pmb-path-card .card-header-accent { height: 6px; background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899); }
    #pmb-student-portal .form-control,
    #pmb-student-portal .form-select,
    #pmb-student-portal .select2-container { max-width: 100%; }
    #pmb-student-portal .form-control.is-invalid,
    #pmb-student-portal .form-select.is-invalid { border-color: #dc3545; background-color: #fff5f5; }
    #pmb-student-portal .is-invalid + .select2-container .select2-selection--single { border-color: #dc3545 !important; background-color: #fff5f5 !important; }
    #pmb-student-portal .d-flex > * { min-width: 0; }
    .pmb-select2-wrap .select2-container { width:100%!important; }
    .pmb-select2-wrap .select2-container .select2-selection--single { height:38px; border:1px solid #dfe5ef; border-radius:.375rem; }
    .pmb-select2-wrap .select2-container--default .select2-selection--single .select2-selection__rendered { line-height:36px; color:#5a6a85; padding-left:.75rem; }
    .pmb-select2-wrap .select2-container--default .select2-selection--single .select2-selection__arrow { height:36px; }
    .pmb-act-as-select-wrap .select2-container--default .select2-selection--single .select2-selection__arrow,
    .pmb-act-as-select-wrap .select2-container--default .select2-selection--single .select2-selection__arrow b { display:none !important; }
    #pmb-student-portal .pmb-upload-card { border-radius: 1rem; border: 1px solid #e7ebf3; transition: transform .18s ease, box-shadow .18s ease; }
    #pmb-student-portal .pmb-upload-card:hover { transform: translateY(-2px); box-shadow: 0 12px 25px rgba(38, 58, 99, .09) !important; }
    #pmb-student-portal .pmb-upload-document { background: linear-gradient(145deg, #ffffff, #f6f9ff); }
    #pmb-student-portal .pmb-upload-payment { background: linear-gradient(145deg, #ffffff, #fff9f2); }
    #pmb-student-portal .pmb-upload-icon { display: grid; width: 42px; height: 42px; flex: 0 0 42px; place-items: center; border-radius: .85rem; background: #e9efff; color: #4265dc; font-size: 1.25rem; }
    #pmb-student-portal .pmb-upload-payment .pmb-upload-icon { background: #fff0dc; color: #d17a19; }
    #pmb-student-portal .pmb-upload-dropzone { display: flex; min-height: 108px; cursor: pointer; flex-direction: column; align-items: center; justify-content: center; gap: .25rem; padding: .9rem; border: 1.5px dashed #9bb6f4; border-radius: .9rem; background: rgba(238, 244, 255, .75); color: #425d9b; text-align: center; transition: border-color .18s ease, background .18s ease, transform .18s ease; }
    #pmb-student-portal .pmb-upload-payment .pmb-upload-dropzone { border-color: #e8bd85; background: rgba(255, 247, 235, .85); color: #9b6422; }
    #pmb-student-portal .pmb-upload-dropzone:hover,
    #pmb-student-portal .pmb-upload-dropzone.is-dragover { transform: translateY(-1px); border-color: #4265dc; background: #eaf0ff; }
    #pmb-student-portal .pmb-upload-dropzone.is-selected { border-style: solid; border-color: #28a879; background: #effbf6; color: #187b5a; }
    #pmb-student-portal .pmb-upload-cloud { font-size: 1.55rem; }
</style>
@endpush

@push('scripts')
<script src="{{ asset('dist/assets/libs/select2/dist/js/select2.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (!window.jQuery || !jQuery.fn.select2) return;
        const $wilayah = jQuery('[data-wilayah-select]');
        if ($wilayah.length) {
            $wilayah.select2({
                width: '100%',
                placeholder: 'Cari nama kecamatan...',
                allowClear: true,
                minimumInputLength: 2,
                ajax: {
                    url: $wilayah.data('ajax-url'),
                    dataType: 'json',
                    delay: 250,
                    data: (params) => ({ q: params.term || '', page: params.page || 1 }),
                    processResults: (data) => data,
                    cache: true,
                },
                language: { inputTooShort: () => 'Ketik minimal 2 karakter untuk mencari kecamatan.' },
            });
        }

        const $actAsSelect = jQuery('[data-act-as-select]');
        if ($actAsSelect.length) {
            $actAsSelect.select2({
                width: '100%',
                placeholder: 'Cari nama, NIK, atau email mahasiswa...',
                allowClear: true,
            });
        }

        const $negara = jQuery('[data-negara-select]');
        if ($negara.length) {
            $negara.select2({
                width: '100%',
                placeholder: 'Pilih negara...',
            });
        }

        const syncSelectLabel = (attrSelect, attrName) => {
            document.querySelectorAll(`[${attrSelect}]`).forEach((select) => {
                const sync = () => {
                    const key = select.getAttribute(attrSelect);
                    const nameInput = document.querySelector(`[${attrName}="${key}"]`);
                    if (nameInput) nameInput.value = select.selectedOptions[0]?.dataset.name || '';
                };
                select.addEventListener('change', sync);
                sync();
            });
        };
        syncSelectLabel('data-income-select', 'data-income-name');
        syncSelectLabel('data-pendidikan-select', 'data-pendidikan-name');
        syncSelectLabel('data-pekerjaan-select', 'data-pekerjaan-name');

        ['ayah', 'ibu'].forEach((group) => {
            const trigger = document.querySelector(`[data-parent-trigger="${group}"]`);
            const fields = document.querySelectorAll(`[data-parent-field="${group}"]`);
            const marks = document.querySelectorAll(`[data-parent-required-mark="${group}"]`);
            if (!trigger) return;
            const syncRequired = () => {
                const isRequired = trigger.value.trim().length > 0;
                fields.forEach((field) => {
                    field.required = isRequired;
                });
                marks.forEach((mark) => {
                    mark.classList.toggle('d-none', !isRequired);
                });
            };
            trigger.addEventListener('input', syncRequired);
            trigger.addEventListener('change', syncRequired);
            syncRequired();
        });

        const profileForm = document.querySelector('[data-profile-form]');
        if (profileForm) {
            const validateUrl = profileForm.dataset.validateUrl;
            const csrfToken = profileForm.querySelector('input[name="_token"]')?.value || '';
            const serverErrors = @json($errors->messages());
            const ajaxTimers = new Map();

            const ensureInvalidFeedback = (input) => {
                const col = input.closest('[class*="col-"]') || input.parentElement;
                let invalidEl = col?.querySelector('.invalid-feedback');
                if (!invalidEl && col) {
                    invalidEl = document.createElement('div');
                    invalidEl.className = 'invalid-feedback';
                    col.appendChild(invalidEl);
                }
                return invalidEl;
            };

            const setFieldState = (input, isValid, message, isEmpty = false) => {
                const col = input.closest('[class*="col-"]') || input.parentElement;
                const invalidEl = isValid ? col?.querySelector('.invalid-feedback') : ensureInvalidFeedback(input);
                const validEl = col?.querySelector('.valid-feedback');
                input.classList.remove('is-invalid', 'is-valid');
                if (isEmpty) {
                    if (invalidEl) invalidEl.textContent = '';
                    if (validEl) validEl.textContent = '';
                    return;
                }
                if (isValid) {
                    input.classList.add('is-valid');
                    if (validEl) validEl.textContent = message || '';
                    if (invalidEl) invalidEl.textContent = '';
                } else {
                    input.classList.add('is-invalid');
                    if (invalidEl) invalidEl.textContent = message || 'Format isian tidak valid.';
                    if (validEl) validEl.textContent = '';
                }
            };

            Object.entries(serverErrors).forEach(([fieldName, messages]) => {
                const input = profileForm.querySelector(`[name="${fieldName}"]`);
                if (input && Array.isArray(messages) && messages.length) {
                    setFieldState(input, false, messages[0]);
                }
            });

            const validateFieldViaAjax = async (input) => {
                const field = input.dataset.ajaxValidate;
                const value = input.value.trim();
                if (!field || !validateUrl) return true;

                if (value === '' && input.required) {
                    setFieldState(input, false, 'Kolom ini wajib diisi.');
                    return false;
                }

                try {
                    const response = await fetch(validateUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ field, value }),
                    });
                    if (!response.ok) return true;
                    const data = await response.json();
                    setFieldState(input, Boolean(data.valid), data.message || '', Boolean(data.empty));
                    return Boolean(data.valid);
                } catch (_) {
                    return true;
                }
            };

            profileForm.querySelectorAll('[data-ajax-validate]').forEach((input) => {
                input.addEventListener('input', () => {
                    const field = input.dataset.ajaxValidate;
                    const maxLen = field === 'rt' || field === 'rw' ? 2 : 16;
                    const digits = input.value.replace(/\D+/g, '').slice(0, maxLen);
                    if (input.value !== digits) input.value = digits;

                    clearTimeout(ajaxTimers.get(input));
                    ajaxTimers.set(input, setTimeout(() => validateFieldViaAjax(input), 260));
                });

                input.addEventListener('blur', () => {
                    clearTimeout(ajaxTimers.get(input));
                    validateFieldViaAjax(input);
                });
            });

            profileForm.querySelectorAll('input:not([type="hidden"]):not([data-ajax-validate]), select').forEach((input) => {
                const clearIfValid = () => {
                    if (!input.classList.contains('is-invalid')) return;
                    if (input.checkValidity()) {
                        setFieldState(input, true, '', true);
                    }
                };
                input.addEventListener('input', clearIfValid);
                input.addEventListener('change', clearIfValid);
            });

            profileForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                let firstInvalid = null;

                const controls = [...profileForm.querySelectorAll('input:not([type="hidden"]), select')];
                for (const input of controls) {
                    if (input.hasAttribute('data-ajax-validate')) {
                        const ok = await validateFieldViaAjax(input);
                        if (!ok && !firstInvalid) firstInvalid = input;
                        continue;
                    }
                    if (!input.checkValidity()) {
                        let msg = input.validationMessage || 'Format isian tidak valid.';
                        if (input.validity.valueMissing) msg = 'Kolom ini wajib diisi.';
                        else if (input.validity.rangeOverflow && input.type === 'date') msg = 'Tanggal harus sebelum hari ini.';
                        setFieldState(input, false, msg);
                        if (!firstInvalid) firstInvalid = input;
                    } else if (input.classList.contains('is-invalid')) {
                        setFieldState(input, true, '', true);
                    }
                }

                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstInvalid.focus({ preventScroll: true });
                    return;
                }

                profileForm.submit();
            });
        }
    });
</script>
@endpush

@section('content')
<div class="container-fluid" id="pmb-student-portal">
    <div class="card pmb-student-hero mb-4">
        <div class="card-body px-4 py-4 position-relative" style="z-index:1">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="pmb-hero-ornament"><i class="ti ti-school"></i></span>
                    <div>
                        <span class="d-inline-block text-uppercase fw-bold small mb-1" style="color:rgba(255,255,255,.82);letter-spacing:.12em;font-size:.7rem;">Portal Calon Mahasiswa</span>
                        <h4 class="fw-bold text-white mb-1">Penerimaan Mahasiswa Baru</h4>
                        <p class="mb-0" style="color:rgba(255,255,255,.86);">Lengkapi biodata, pilih jalur pendaftaran, unggah berkas, dan pantau hasil seleksi Anda.</p>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-2 fw-semibold">
                        <i class="ti ti-sparkles me-1"></i>Universitas Cipta Wacana
                    </span>
                </div>
            </div>
        </div>
    </div>

    @if($isActingAsCandidate ?? false)
        <div class="card pmb-acting-banner mb-4">
            <div class="card-body px-4 py-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-circle bg-white bg-opacity-25 d-grid" style="width:42px;height:42px;place-items:center"><i class="ti ti-user-check fs-5 text-white"></i></span>
                    <div>
                        <div class="small fw-semibold" style="color:rgba(255,255,255,.85)">Mode Operator / Marketing Aktif</div>
                        <div class="fw-bold text-white">Anda sedang berperan sebagai Mahasiswa: {{ $actingTargetName }} <span class="fw-normal opacity-75">({{ $actingTargetEmail ?: 'Belum ada email' }})</span></div>
                    </div>
                </div>
                <form method="POST" action="{{ route('pmb.act-as.stop') }}">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold text-primary">
                        <i class="ti ti-logout me-1"></i>Kembali ke Akun Sendiri
                    </button>
                </form>
            </div>
        </div>
    @endif

    @if(($canActAsAnyCandidate ?? false) || ($canActAsReferralCandidate ?? false))
        <div class="card pmb-acting-card shadow-sm mb-4">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h6 class="fw-bold text-primary mb-1">
                            <i class="ti ti-users-group me-1"></i>
                            {{ ($canActAsAnyCandidate ?? false) ? 'Mode Petugas / Admin: Login Sebagai Mahasiswa' : 'Mode Marketing: Berperan Sebagai Mahasiswa Referral Anda' }}
                        </h6>
                        <p class="small text-muted mb-0">
                            {{ ($canActAsAnyCandidate ?? false)
                                ? 'Pilih calon mahasiswa untuk membantu mengisi biodata, memilih jalur, mengunggah berkas, atau mengirim bukti bayar langsung dari halaman ini.'
                                : 'Pilih calon mahasiswa yang menjadi referral Anda untuk membantu melengkapi pendaftaran mereka di menu Penerimaan Mahasiswa Baru.' }}
                        </p>
                    </div>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">{{ $actableCandidates->count() }} Mahasiswa Tersedia</span>
                </div>
                @if($actableCandidates->isNotEmpty())
                    <form method="POST" action="{{ route('pmb.act-as.start') }}" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-12 col-md-9 pmb-select2-wrap pmb-act-as-select-wrap">
                            <select class="form-select" name="candidate_id" data-act-as-select required>
                                <option value="">Pilih mahasiswa...</option>
                                @foreach($actableCandidates as $actCandidate)
                                    @php $latestReg = $actCandidate->registrations->first(); @endphp
                                    <option value="{{ $actCandidate->id }}" @selected(($isActingAsCandidate ?? false) && $candidate?->id === $actCandidate->id)>
                                        {{ $actCandidate->nama_mahasiswa }}
                                        @if($actCandidate->nik) · NIK: {{ $actCandidate->nik }} @endif
                                        @if($latestReg) · {{ $latestReg->nomor_pendaftaran }} ({{ $latestReg->program1?->nama_prodi ?? 'Belum pilih prodi' }}) @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <button type="submit" class="btn btn-primary w-100 rounded-pill">
                                <i class="ti ti-login me-1"></i>Masuk sbg Mahasiswa
                            </button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-light border mb-0 small text-muted">
                        Belum ada data mahasiswa {{ ($canActAsAnyCandidate ?? false) ? 'yang terdaftar' : 'referral Anda' }} saat ini.
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if(session('success'))
    <div class="alert alert-success" data-app-toast>{{ session('success') }}</div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger" data-app-toast>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @php
    $hasRegistration = $registrations->isNotEmpty();
    $requiredDocuments = $registrations->flatMap(fn($registration) => $registration->path?->documentRequirements?->where('is_required', true) ?? collect());
    $allDocumentsReady = $hasRegistration && $requiredDocuments->every(fn($requirement) => $registrations->flatMap->documents->contains(fn($document) => $document->requirement_id === $requirement->id && $document->status_verifikasi === 'valid'));
    $allPaymentsReady = $hasRegistration && $registrations->flatMap->payments->isNotEmpty() && $registrations->flatMap->payments->every(fn($payment) => $payment->status === 'lunas');
    $selectionStarted = $registrations->contains(fn($registration) => in_array($registration->status, ['review', 'sudah_ujian', 'lulus', 'diterima', 'ditolak', 'mundur'], true));
    $roadmap = [
    ['title' => 'Lengkapi data diri', 'done' => (bool) $profileComplete],
    ['title' => 'Pilih pendaftaran', 'done' => $hasRegistration],
    ['title' => 'Unggah berkas', 'done' => $allDocumentsReady],
    ['title' => 'Selesaikan pembayaran', 'done' => $allPaymentsReady],
    ['title' => 'Pantau seleksi', 'done' => $selectionStarted],
    ];
    $currentRoadmapStep = collect($roadmap)->search(fn($step) => !$step['done']);
    if ($currentRoadmapStep === false) $currentRoadmapStep = count($roadmap) - 1;
    @endphp

    <div class="card pmb-roadmap-card shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h5 class="mb-1 fw-bold"><i class="ti ti-route me-1 text-primary"></i>Roadmap pendaftaran</h5>
                    <p class="text-muted mb-0">Ikuti tahapan ini sampai proses seleksi selesai.</p>
                </div>
                <span class="badge rounded-pill px-3 py-2 {{ $profileComplete ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">{{ $profileComplete ? 'Progres tersimpan' : 'Mulai dari data diri' }}</span>
            </div>
            <div class="row g-2">
                @foreach($roadmap as $index => $step)
                <div class="col-12 col-sm-6 col-xl">
                    <button type="button" data-roadmap-go="{{ $index }}" class="btn pmb-roadmap-btn text-start d-flex align-items-center gap-2 h-100 w-100 rounded-3 border p-3 {{ $step['done'] ? 'border-success bg-success-subtle' : ($currentRoadmapStep === $index ? 'border-primary bg-primary-subtle' : 'bg-light') }}">
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 {{ $step['done'] ? 'bg-success text-white' : ($currentRoadmapStep === $index ? 'bg-primary text-white' : 'bg-white text-muted border') }}" style="width:30px;height:30px">{{ $step['done'] ? '✓' : $index + 1 }}</span>
                        <span class="small fw-semibold text-dark">{{ $step['title'] }}</span>
                    </button>
                </div>
                @endforeach
            </div>
            @if(!$hasRegistration)
            <div class="alert alert-info py-2 mt-3 mb-0">
                @if(!$profileComplete)
                Lengkapi dan simpan biodata pada langkah pertama untuk melanjutkan.
                @elseif($admissionCards->isNotEmpty())
                Biodata tersimpan. Pilih kartu jalur pada langkah berikutnya untuk membuat pendaftaran.
                @else
                Biodata tersimpan. Kartu jalur akan muncul saat periode dan jadwal jalurnya dibuka.
                @endif
            </div>
            @endif
        </div>
    </div>

    <div class="card mb-4" id="biodata" data-roadmap-panel="0" @if($currentRoadmapStep !==0) hidden @endif>
        <div class="card-header">
            <h5 class="card-title mb-0">1. Data diri calon mahasiswa</h5><small class="text-muted">Data akan tersimpan dan dapat dilengkapi kembali.</small>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('pmb.profile.update') }}" data-profile-form data-validate-url="{{ route('pmb.profile.validate-field') }}" novalidate>
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-12">
                        <h6 class="text-primary mb-0">Identitas dan kelahiran</h6>
                    </div>
                    <div class="col-md-4"><label class="form-label">Nama lengkap sesuai identitas</label><input class="form-control" name="nama_mahasiswa" value="{{ old('nama_mahasiswa', $candidate->nama_mahasiswa ?? (($isActingAsCandidate ?? false) ? $actingTargetName : auth()->user()->name)) }}" required maxlength="255"></div>
                    <div class="col-md-4"><label class="form-label">NIK</label><input class="form-control" name="nik" value="{{ old('nik', $candidate->nik ?? '') }}" inputmode="numeric" maxlength="16" placeholder="16 angka" data-ajax-validate="nik"><div class="invalid-feedback"></div><div class="valid-feedback"></div></div>
                    <div class="col-md-4"><label class="form-label">NISN</label><input class="form-control" name="nisn" value="{{ old('nisn', $candidate->nisn ?? '') }}"></div>
                    <div class="col-md-3"><label class="form-label">NPWP</label><input class="form-control" name="npwp" value="{{ old('npwp', $candidate->npwp ?? '') }}"></div>
                    <div class="col-md-3"><label class="form-label">Jenis kelamin</label><select class="form-select" name="jenis_kelamin">
                            <option value="">Pilih</option>
                            <option value="L" @selected(old('jenis_kelamin', $candidate->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin', $candidate->jenis_kelamin ?? '') === 'P')>Perempuan</option>
                        </select></div>
                    <div class="col-md-3"><label class="form-label">Tempat lahir</label><input class="form-control" name="tempat_lahir" value="{{ old('tempat_lahir', $candidate->tempat_lahir ?? '') }}"></div>
                    <div class="col-md-3"><label class="form-label">Tanggal lahir</label><input class="form-control" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $candidate?->tanggal_lahir?->format('Y-m-d')) }}"></div>
                    <div class="col-md-3"><label class="form-label">Agama</label><select class="form-select" name="id_agama"><option value="">Pilih agama</option>@foreach($agamaOptions as $agama)<option value="{{ $agama->id_agama }}" @selected(old('id_agama', $candidate->id_agama ?? '') == $agama->id_agama)>{{ $agama->nama_agama }}</option>@endforeach</select></div>
                    <div class="col-md-3"><label class="form-label">Alat transportasi</label><select class="form-select" name="id_alat_transportasi"><option value="">Pilih transportasi</option>@foreach($transportOptions as $transport)<option value="{{ $transport->id_alat_transportasi }}" @selected(old('id_alat_transportasi', $candidate->id_alat_transportasi ?? '') == $transport->id_alat_transportasi)>{{ $transport->nama_alat_transportasi }}</option>@endforeach</select></div>

                    <div class="col-12 mt-4">
                        <h6 class="text-primary mb-0">Alamat dan kontak</h6>
                    </div>
                    <div class="col-md-4"><label class="form-label">Jalan</label><input class="form-control" name="jalan" value="{{ old('jalan', $candidate->jalan ?? '') }}"></div>
                    <div class="col-md-2"><label class="form-label">Dusun</label><input class="form-control" name="dusun" value="{{ old('dusun', $candidate->dusun ?? '') }}"></div>
                    <div class="col-6 col-md-2"><label class="form-label">RT</label><input class="form-control" name="rt" value="{{ old('rt', $candidate->rt ?? '') }}" inputmode="numeric" maxlength="2" placeholder="01" data-ajax-validate="rt"><div class="invalid-feedback"></div><div class="valid-feedback"></div></div>
                    <div class="col-6 col-md-2"><label class="form-label">RW</label><input class="form-control" name="rw" value="{{ old('rw', $candidate->rw ?? '') }}" inputmode="numeric" maxlength="2" placeholder="02" data-ajax-validate="rw"><div class="invalid-feedback"></div><div class="valid-feedback"></div></div>
                    <div class="col-md-2"><label class="form-label">Kode pos</label><input class="form-control" name="kode_pos" value="{{ old('kode_pos', $candidate->kode_pos ?? '') }}"></div>
                    <div class="col-md-4"><label class="form-label">Kelurahan / desa</label><input class="form-control" name="kelurahan" value="{{ old('kelurahan', $candidate->kelurahan ?? '') }}"></div>
                    <div class="col-md-4 pmb-select2-wrap"><label class="form-label">Kecamatan</label><select class="form-select" name="id_wilayah" data-wilayah-select data-ajax-url="{{ route('pmb.reference.wilayahs') }}"><option value="">Cari nama kecamatan...</option>@if($candidateRegion)<option value="{{ $candidateRegion->id_wilayah }}" selected>{{ $candidateRegion->nama_wilayah }}</option>@endif</select><small class="text-muted">Ketik minimal 2 karakter untuk mencari wilayah.</small></div>
                    <div class="col-md-4 pmb-select2-wrap"><label class="form-label">Negara</label><select class="form-select" name="id_negara" data-negara-select>@foreach($countryOptions as $country)<option value="{{ $country->id_negara }}" @selected(old('id_negara', $candidate->id_negara ?? 'ID') == $country->id_negara)>{{ $country->nama_negara }} ({{ $country->id_negara }})</option>@endforeach</select></div>
                    <div class="col-md-4"><label class="form-label">Nomor HP</label><input class="form-control" name="handphone" value="{{ old('handphone', $candidate->handphone ?? '') }}"></div>
                    <div class="col-md-4"><label class="form-label">Telepon</label><input class="form-control" name="telepon" value="{{ old('telepon', $candidate->telepon ?? '') }}"></div>
                    <div class="col-md-4"><label class="form-label">Email</label><input class="form-control" value="{{ $actingTargetEmail ?? auth()->user()->email }}" readonly><small class="text-muted">Mengikuti email akun.</small></div>

                    <div class="col-12 mt-4">
                        <h6 class="text-primary mb-0">Data KIP dan kesejahteraan</h6>
                    </div>
                    <div class="col-md-3"><label class="form-label">Nomor daftar KIP</label><input class="form-control" name="nomor_daftar_kip" value="{{ old('nomor_daftar_kip', $candidate->nomor_daftar_kip ?? '') }}"></div>
                    <div class="col-md-3"><label class="form-label">Nomor KIP</label><input class="form-control" name="nomor_kip" value="{{ old('nomor_kip', $candidate->nomor_kip ?? '') }}"></div>
                    <div class="col-md-3"><label class="form-label">Nomor KKS</label><input class="form-control" name="nomor_kks" value="{{ old('nomor_kks', $candidate->nomor_kks ?? '') }}"></div>
                    <div class="col-md-3"><label class="form-label">Nomor KPS / PKH</label><input class="form-control" name="nomor_kps" value="{{ old('nomor_kps', $candidate->nomor_kps ?? '') }}"></div>
                    <div class="col-md-3"><label class="form-label">Penerima KPS</label><select class="form-select" name="penerima_kps">
                            <option value="0">Tidak</option>
                            <option value="1" @selected(old('penerima_kps', $candidate->penerima_kps ?? false))>Ya</option>
                        </select></div>
                    <div class="col-md-3"><label class="form-label">Terdaftar DTKS</label><select class="form-select" name="terdaftar_dtks">
                            <option value="0">Tidak</option>
                            <option value="1" @selected(old('terdaftar_dtks', $candidate->terdaftar_dtks ?? false))>Ya</option>
                        </select></div>

                    @foreach([
                    'ayah' => ['title' => 'Data ayah', 'key' => 'ayah', 'fields' => [['nik_ayah','NIK'],['nama_ayah','Nama'],['tanggal_lahir_ayah','Tanggal lahir','date'],['id_pendidikan_ayah','Pendidikan'],['nama_pendidikan_ayah','Pendidikan'],['id_pekerjaan_ayah','Pekerjaan'],['nama_pekerjaan_ayah','Pekerjaan'],['id_penghasilan_ayah','Kode penghasilan'],['nama_penghasilan_ayah','Penghasilan']]],
                    'ibu' => ['title' => 'Data ibu kandung', 'key' => 'ibu', 'fields' => [['nik_ibu','NIK'],['nama_ibu_kandung','Nama'],['tanggal_lahir_ibu','Tanggal lahir','date'],['id_pendidikan_ibu','Pendidikan'],['nama_pendidikan_ibu','Pendidikan'],['id_pekerjaan_ibu','Pekerjaan'],['nama_pekerjaan_ibu','Pekerjaan'],['id_penghasilan_ibu','Kode penghasilan'],['nama_penghasilan_ibu','Penghasilan']]],
                    'wali' => ['title' => 'Data wali (jika ada)', 'key' => 'wali', 'fields' => [['nama_wali','Nama'],['tanggal_lahir_wali','Tanggal lahir','date'],['id_pendidikan_wali','Pendidikan'],['nama_pendidikan_wali','Pendidikan'],['id_pekerjaan_wali','Pekerjaan'],['nama_pekerjaan_wali','Pekerjaan'],['id_penghasilan_wali','Kode penghasilan'],['nama_penghasilan_wali','Penghasilan']]],
                    ] as $group)
                    @php($parentGroup = $group['key'])
                    @php($isRequiredParentGroup = in_array($parentGroup, ['ayah', 'ibu'], true))
                    <div class="col-12 mt-4">
                        <h6 class="text-primary mb-0">{{ $group['title'] }}</h6>
                    </div>
                    @foreach($group['fields'] as $field)
                    @if(str_starts_with($field[0], 'id_pendidikan_'))
                    @php($eduNameField = str_replace('id_', 'nama_', $field[0]))
                    <div class="col-md-3"><label class="form-label">Pendidikan {{ $parentGroup }} @if($isRequiredParentGroup)<span class="text-danger d-none" data-parent-required-mark="{{ $parentGroup }}">*</span>@endif</label><select class="form-select" name="{{ $field[0] }}" data-pendidikan-select="{{ $field[0] }}" @if($isRequiredParentGroup) data-parent-field="{{ $parentGroup }}" @endif><option value="">Pilih pendidikan</option>@foreach($educationOptions as $edu)<option value="{{ $edu->id_jenjang_didik }}" data-name="{{ $edu->nama_jenjang_didik }}" @selected(old($field[0], $candidate->{$field[0]} ?? '') == $edu->id_jenjang_didik)>{{ $edu->nama_jenjang_didik }}</option>@endforeach</select><input type="hidden" name="{{ $eduNameField }}" value="{{ old($eduNameField, $candidate->{$eduNameField} ?? '') }}" data-pendidikan-name="{{ $field[0] }}"></div>
                    @elseif(str_starts_with($field[0], 'nama_pendidikan_'))
                    @elseif(str_starts_with($field[0], 'id_pekerjaan_'))
                    @php($jobNameField = str_replace('id_', 'nama_', $field[0]))
                    <div class="col-md-3"><label class="form-label">Pekerjaan {{ $parentGroup }} @if($isRequiredParentGroup)<span class="text-danger d-none" data-parent-required-mark="{{ $parentGroup }}">*</span>@endif</label><select class="form-select" name="{{ $field[0] }}" data-pekerjaan-select="{{ $field[0] }}" @if($isRequiredParentGroup) data-parent-field="{{ $parentGroup }}" @endif><option value="">Pilih pekerjaan</option>@foreach($jobOptions as $job)<option value="{{ $job->id_pekerjaan }}" data-name="{{ $job->nama_pekerjaan }}" @selected(old($field[0], $candidate->{$field[0]} ?? '') == $job->id_pekerjaan)>{{ $job->nama_pekerjaan }}</option>@endforeach</select><input type="hidden" name="{{ $jobNameField }}" value="{{ old($jobNameField, $candidate->{$jobNameField} ?? '') }}" data-pekerjaan-name="{{ $field[0] }}"></div>
                    @elseif(str_starts_with($field[0], 'nama_pekerjaan_'))
                    @elseif(str_starts_with($field[0], 'id_penghasilan_'))
                    @php($incomeNameField = str_replace('id_', 'nama_', $field[0]))
                    <div class="col-md-3"><label class="form-label">Penghasilan {{ $parentGroup }} @if($isRequiredParentGroup)<span class="text-danger d-none" data-parent-required-mark="{{ $parentGroup }}">*</span>@endif</label><select class="form-select" name="{{ $field[0] }}" data-income-select="{{ $field[0] }}" @if($isRequiredParentGroup) data-parent-field="{{ $parentGroup }}" @endif><option value="">Pilih penghasilan</option>@foreach($incomeOptions as $income)<option value="{{ $income->id_penghasilan }}" data-name="{{ $income->nama_penghasilan }}" @selected(old($field[0], $candidate->{$field[0]} ?? '') == $income->id_penghasilan)>{{ $income->nama_penghasilan }}</option>@endforeach</select><input type="hidden" name="{{ $incomeNameField }}" value="{{ old($incomeNameField, $candidate->{$incomeNameField} ?? '') }}" data-income-name="{{ $field[0] }}"></div>
                    @elseif(str_starts_with($field[0], 'nama_penghasilan_'))
                    @elseif($field[0] === 'nama_ibu_kandung')
                    <div class="col-md-3"><label class="form-label">{{ $field[1] }} <span class="text-danger">*</span></label><input class="form-control" name="{{ $field[0] }}" type="text" value="{{ old($field[0], $candidate->{$field[0]} ?? '') }}" data-parent-trigger="{{ $parentGroup }}" required></div>
                    @elseif($field[0] === 'nama_ayah')
                    <div class="col-md-3"><label class="form-label">{{ $field[1] }}</label><input class="form-control" name="{{ $field[0] }}" type="text" value="{{ old($field[0], $candidate->{$field[0]} ?? '') }}" data-parent-trigger="{{ $parentGroup }}"></div>
                    @elseif(in_array($field[0], ['nik_ayah', 'nik_ibu'], true))
                    <div class="col-md-3"><label class="form-label">{{ $field[1] }} <span class="text-danger d-none" data-parent-required-mark="{{ $parentGroup }}">*</span></label><input class="form-control" name="{{ $field[0] }}" type="text" inputmode="numeric" maxlength="16" placeholder="16 angka" value="{{ old($field[0], $candidate->{$field[0]} ?? '') }}" data-parent-field="{{ $parentGroup }}" data-ajax-validate="{{ $field[0] }}"><div class="invalid-feedback"></div><div class="valid-feedback"></div></div>
                    @else
                    <div class="col-md-3"><label class="form-label">{{ $field[1] }} @if($isRequiredParentGroup)<span class="text-danger d-none" data-parent-required-mark="{{ $parentGroup }}">*</span>@endif</label><input class="form-control" name="{{ $field[0] }}" type="{{ $field[2] ?? 'text' }}" value="{{ old($field[0], $candidate->{$field[0]} ?? '') }}" @if(($field[2] ?? '') === 'date') max="{{ today()->subDay()->toDateString() }}" @endif @if($isRequiredParentGroup) data-parent-field="{{ $parentGroup }}" @endif></div>
                    @endif
                    @endforeach
                    @endforeach

                    @if(($isActingAsCandidate ?? false) || ($canActAsAnyCandidate ?? false) || ($canActAsReferralCandidate ?? false))
                    <div class="col-12 mt-4">
                        <h6 class="text-primary mb-0">Data akademik dan verifikasi</h6>
                    </div>
                    <div class="col-md-3"><label class="form-label">NIM</label><input class="form-control" value="{{ $candidate->nim ?? 'Belum diterbitkan' }}" readonly></div>
                    <div class="col-md-5"><label class="form-label">ID mahasiswa DIKTI</label><input class="form-control" value="{{ $candidate->id_mahasiswa ?? 'Belum tersinkronisasi' }}" readonly></div>
                    <div class="col-md-2"><label class="form-label">Status verifikasi KTP</label><input class="form-control" value="{{ ($candidate?->is_ktp_verified) ? 'Terverifikasi' : 'Belum diverifikasi' }}" readonly></div>
                    <div class="col-md-2"><label class="form-label">Berkas KTP</label><input class="form-control" value="{{ $candidate?->file_ktp_path ? 'Sudah tercatat' : 'Belum diunggah' }}" readonly></div>
                    <div class="col-md-6"><label class="form-label">Terakhir sinkron feeder</label><input class="form-control" value="{{ $candidate?->last_update_feeder ?? 'Belum tersinkronisasi' }}" readonly></div>
                    <div class="col-md-6"><label class="form-label">Dibuat di feeder</label><input class="form-control" value="{{ $candidate?->tgl_create_feeder ?? 'Belum tersinkronisasi' }}" readonly></div>
                    <div class="col-12">
                        <div class="alert alert-light border mb-0 small">Data akademik, berkas KTP, dan status sinkronisasi dikelola sistem/admin agar tidak berubah tanpa proses verifikasi.</div>
                    </div>
                    @endif
                </div>
                <div class="d-flex flex-wrap align-items-center gap-3 mt-3"><button class="btn btn-primary" type="submit"><i class="ti ti-device-floppy me-1"></i>Simpan data diri</button><span class="small text-muted">Email akun: {{ $actingTargetEmail ?? auth()->user()->email }}</span></div>
            </form>
        </div>
    </div>

    <div class="row" id="pendaftaran">
        <div class="col-12" data-roadmap-panel="1" @if($currentRoadmapStep !==1) hidden @endif>
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
                <div>
                    <h5 class="mb-1">2. Pilih jalur pendaftaran</h5>
                    <p class="text-muted mb-0">Pilih kartu jalur yang tersedia, lalu tentukan periode dan program studi.</p>
                </div>
            </div>
            @if($admissionCards->isNotEmpty())
            <div class="row g-3 mb-4">
                @foreach($admissionCards as $card)
                @php($selectedRegistration = $registrations->first(fn($registration) => (string) $registration->path_id === (string) $card['path']->id))
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 pmb-path-card shadow-sm {{ (string) $card['path']->id === $selectedPathId ? 'border-danger border-2' : '' }}">
                        <div class="card-header-accent"></div>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                <h5 class="card-title mb-0">{{ $card['path']->nama_jalur }}</h5><span class="badge {{ (string) $card['path']->id === $selectedPathId ? 'bg-danger' : 'bg-primary-subtle text-primary' }}">{{ (string) $card['path']->id === $selectedPathId ? 'Jalur dipilih' : $card['options']->count().' pilihan' }}</span>
                            </div>
                            @if($card['path']->deskripsi)<p class="text-muted small">{{ $card['path']->deskripsi }}</p>@endif
                            <form method="POST" action="{{ route('pmb.registrations.store') }}" class="mt-auto" data-admission-form>
                                @csrf
                                <input type="hidden" name="referral_code" value="{{ old('referral_code', session('pmb_referral_code')) }}">
                                <input type="hidden" name="path_id" value="{{ $card['path']->id }}">
                                <input type="hidden" name="period_id">
                                <input type="hidden" name="prodi_id">
                                <label class="form-label">Periode pendaftaran</label>
                                <select class="form-select mb-2" data-admission-period required>
                                    <option value="">Pilih periode</option>
                                    @foreach($card['options']->unique('period_id') as $option)
                                    <option value="{{ $option['period_id'] }}" @selected(((string) $card['path']->id === $selectedPathId && (string) $option['period_id'] === $selectedPeriodId) || ($selectedPathId === '' && $selectedRegistration && (string) $selectedRegistration->period_id === (string) $option['period_id']))>{{ $option['period_name'] }} ({{ $option['schedule_start'] }}–{{ $option['schedule_end'] }})</option>
                                    @endforeach
                                </select>
                                <label class="form-label">Program studi</label>
                                <select class="form-select mb-2" data-admission-program required disabled>
                                    <option value="">Pilih periode terlebih dahulu</option>
                                    @foreach($card['options'] as $option)
                                    <option value="{{ $option['program_id'] }}" data-period="{{ $option['period_id'] }}" data-fee-configured="{{ $option['fee_configured'] ? '1' : '0' }}" data-amount="{{ $option['amount'] ?? '' }}" data-spp="{{ $option['amount_spp'] ?? '' }}" @selected($selectedPathId === '' && $selectedRegistration && (string) $selectedRegistration->period_id === (string) $option['period_id'] && (string) $selectedRegistration->prodi_id_1 === (string) $option['program_id'])>{{ $option['program_name'] }}</option>
                                    @endforeach
                                </select>
                                <div class="alert alert-info py-2 small mb-3" data-admission-fee>Pilih program untuk melihat biaya pendaftaran dan SPP per semester.</div>
                                <button class="btn btn-primary w-100" type="submit" @disabled(!$profileComplete)>{{ $profileComplete ? 'Daftar melalui jalur ini' : 'Lengkapi biodata terlebih dahulu' }}</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="alert alert-info mb-4">
                @if($periods->isEmpty())
                Belum ada periode yang sedang dibuka. Periode PMB perlu aktif dan tanggal hari ini harus berada di antara tanggal mulai dan selesai.
                @elseif($paths->isEmpty() || $programs->isEmpty())
                Jalur atau program studi belum disiapkan admin PMB.
                @else
                Belum ada kombinasi jalur dan program studi dengan biaya untuk periode aktif. Minta admin melengkapi pengaturan biaya PMB.
                @endif
            </div>
            @endif
        </div>

        <div class="col-12" id="registration-tracking" @if($currentRoadmapStep < 2) hidden @endif>
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Tahapan pendaftaran saya</h5>
                </div>
                <div class="card-body">
                    @forelse($registrations as $registration)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2" data-roadmap-panel="4" @if($currentRoadmapStep !==4) hidden @endif>
                            <div>
                                <h6 class="mb-1">{{ $registration->nomor_pendaftaran }}</h6>
                                <span class="text-muted">
                                    {{ $registration->period?->nama_periode ?? 'Periode tidak tersedia' }} ·
                                    {{ $registration->path?->nama_jalur ?? 'Jalur tidak tersedia' }} ·
                                    {{ $registration->program1?->nama_prodi ?? 'Program studi tidak tersedia' }}
                                </span>
                                @if($registration->nominal_spp !== null)
                                <div class="small text-muted mt-1">SPP per semester: <strong class="text-dark">Rp {{ number_format((float) $registration->nominal_spp, 0, ',', '.') }}</strong></div>
                                @endif
                            </div>
                            <span class="badge bg-primary-subtle text-primary align-self-start">{{ str_replace('_', ' ', ucfirst($registration->status)) }}</span>
                        </div>

                        @if($registration->payments->isNotEmpty())
                            @foreach($registration->payments as $payment)
                            <?php
                                $paidAmount = $payment->paidAmount();
                                $remainingAmount = $payment->remainingAmount();
                                $availableAmount = $payment->availableInstallmentAmount();
                                $minPayable = $payment->minimumPayableAmount();
                                $isInitialPay = $payment->isInitialPayment();
                            ?>
                            <div class="border-top pt-3 mt-3" data-roadmap-panel="3" @if($currentRoadmapStep !==3) hidden @endif>
                                <div class="card border-0 shadow-sm pmb-upload-card pmb-upload-payment">
                                    <div class="card-body">
                                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                                            <div class="d-flex gap-2 align-items-center">
                                                <span class="pmb-upload-icon"><i class="ti ti-credit-card"></i></span>
                                                <div>
                                                    <div class="small text-muted">{{ $registration->nomor_pendaftaran }}</div>
                                                    <h6 class="mb-0 fw-bold">{{ ucfirst(str_replace('_', ' ', $payment->jenis_tagihan)) }} · Rp {{ number_format($payment->nominal_tagihan, 0, ',', '.') }}</h6>
                                                </div>
                                            </div>
                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3 py-2">{{ str_replace('_', ' ', ucfirst($payment->status)) }}</span>
                                        </div>

                                        <div class="alert alert-warning border-warning-subtle bg-warning-subtle text-dark py-2 px-3 small mb-3">
                                            <div class="fw-semibold mb-1"><i class="ti ti-info-circle me-1"></i>Ketentuan Pembayaran Angsuran (Cicilan)</div>
                                            <ul class="mb-0 ps-3">
                                                <li>Pembayaran dapat diangsur, dengan <strong>pembayaran awal minimal 50%</strong> dari biaya PMB (<strong>Rp {{ number_format((float) $payment->nominal_tagihan * 0.5, 0, ',', '.') }}</strong>).</li>
                                                <li>Sisa tagihan dapat dicicil bertahap selama <strong>proses seleksi</strong> berlangsung.</li>
                                                <li><strong>Pelunasan 100%</strong> wajib diselesaikan <strong>saat dinyatakan diterima</strong>.</li>
                                            </ul>
                                        </div>

                                        <div class="d-flex flex-wrap gap-3 small text-muted mb-3">
                                            <span>Terverifikasi: <strong class="text-success">Rp {{ number_format($paidAmount, 0, ',', '.') }}</strong></span>
                                            <span>Sisa Tagihan: <strong class="text-danger">Rp {{ number_format($remainingAmount, 0, ',', '.') }}</strong></span>
                                        </div>

                                        @if($payment->installments->isNotEmpty())
                                            <div class="w-100 border rounded-3 p-3 bg-white mb-3">
                                                <strong class="small d-block mb-2"><i class="ti ti-receipt me-1 text-primary"></i>Riwayat Pembayaran &amp; Kwitansi</strong>
                                                @foreach($payment->installments as $installment)
                                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 {{ $loop->last ? '' : 'border-bottom' }} small">
                                                        <div>
                                                            <code>{{ $installment->nomor_kwitansi }}</code> · <strong>Rp {{ number_format((float) $installment->nominal_bayar, 0, ',', '.') }}</strong>
                                                            <span class="badge bg-secondary-subtle text-secondary ms-1">{{ str_replace('_', ' ', ucfirst($installment->status)) }}</span>
                                                            <div class="text-muted" style="font-size:.75rem">{{ ($installment->tanggal_bayar ?? $installment->created_at)?->format('d/m/Y H:i') }}</div>
                                                        </div>
                                                        <div class="d-flex gap-1">
                                                            <a class="btn btn-outline-primary btn-sm py-0 px-2" href="{{ route('admin.pmb.installments.receipt', $installment->id) }}" target="_blank" rel="noopener"><i class="ti ti-receipt me-1"></i>Kwitansi</a>
                                                            @if($installment->file_bukti_bayar)
                                                                <a class="btn btn-outline-secondary btn-sm py-0 px-2" href="{{ route('admin.pmb.installments.proof', $installment->id) }}" target="_blank" rel="noopener">Lihat bukti</a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @elseif($payment->file_bukti_bayar)
                                            <a class="btn btn-outline-secondary btn-sm mb-3" href="{{ route('pmb.payments.download', $payment->id) }}">Lihat bukti</a>
                                        @endif

                                        @if($payment->status !== 'lunas' && $availableAmount > 0)
                                        <form method="POST" action="{{ route('pmb.payments.proof', [$registration->id, $payment->id]) }}" enctype="multipart/form-data" class="row g-2">
                                            @csrf
                                            <div class="col-12 col-md-5">
                                                <label class="form-label small fw-semibold mb-1" for="student-nominal-{{ $payment->id }}">
                                                    Nominal bayar (Rp) · {{ $isInitialPay ? 'Min. 50%: Rp '.number_format($minPayable, 0, ',', '.') : 'Maks: Rp '.number_format($availableAmount, 0, ',', '.') }}
                                                </label>
                                                <input class="form-control" id="student-nominal-{{ $payment->id }}" type="number" name="nominal_bayar" min="{{ $minPayable }}" max="{{ $availableAmount }}" step="1000" value="{{ $availableAmount }}" required>
                                            </div>
                                            <div class="col-12 col-md-7">
                                                <label class="form-label small fw-semibold mb-1" for="student-note-{{ $payment->id }}">Catatan transfer (opsional)</label>
                                                <input class="form-control" id="student-note-{{ $payment->id }}" type="text" name="catatan" maxlength="255" placeholder="{{ $isInitialPay ? 'Misal: Pembayaran awal 50%' : 'Misal: Cicilan tahap berikutnya / pelunasan' }}">
                                            </div>
                                            <div class="col-12">
                                                <input class="visually-hidden" id="student-payment-file-{{ $payment->id }}" type="file" name="bukti_bayar" accept=".pdf,.jpg,.jpeg,.png" required data-student-file-input>
                                                <label class="pmb-upload-dropzone" for="student-payment-file-{{ $payment->id }}" data-student-dropzone>
                                                    <i class="ti ti-cloud-upload pmb-upload-cloud"></i>
                                                    <span data-student-filename>Seret bukti transfer ke sini atau <strong>klik untuk memilih</strong></span>
                                                    <small>PDF, JPG, JPEG, PNG · Maksimal 5 MB</small>
                                                </label>
                                            </div>
                                            <div class="col-12 d-flex justify-content-end">
                                                <button class="btn btn-primary" type="submit"><i class="ti ti-upload me-1"></i>Kirim Pembayaran &amp; Bukti</button>
                                            </div>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="alert alert-info border-0 mt-3 mb-0" data-roadmap-panel="3" @if($currentRoadmapStep !==3) hidden @endif>
                                <strong>{{ $registration->nomor_pendaftaran }}</strong> — Tagihan biaya pendaftaran belum ditetapkan oleh Admin PMB. Anda tetap dapat melengkapi berkas persyaratan terlebih dahulu.
                            </div>
                        @endif

                        @if($registration->path?->documentRequirements?->isNotEmpty())
                        <div class="border-top pt-3 mt-3" data-roadmap-panel="2" @if($currentRoadmapStep !==2) hidden @endif>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <h6 class="fw-bold mb-0"><i class="ti ti-folder-up me-1 text-primary"></i>Berkas Persyaratan</h6>
                                    <small class="text-muted">Unggah dokumen sesuai format yang diminta. Seret file ke kotak unggah atau klik untuk memilih.</small>
                                </div>
                            </div>
                            <div class="row g-3">
                                @foreach($registration->path->documentRequirements as $requirement)
                                <?php
                                    $uploaded = $registration->documents->firstWhere('requirement_id', $requirement->id);
                                    [$docLabel, $docClass] = match($uploaded?->status_verifikasi) {
                                        'valid' => ['Valid / Disetujui', 'success'],
                                        'invalid' => ['Perlu Perbaikan', 'danger'],
                                        'pending' => ['Menunggu Verifikasi', 'warning'],
                                        default => ['Belum Diunggah', 'secondary'],
                                    };
                                    $acceptFormats = collect(explode(',', $requirement->format_file))->map(fn($ext) => '.'.trim($ext))->implode(',');
                                ?>
                                <div class="col-12 col-lg-6">
                                    <div class="card h-100 border-0 shadow-sm pmb-upload-card pmb-upload-document">
                                        <div class="card-body d-flex flex-column">
                                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                                <div class="d-flex gap-2 align-items-center">
                                                    <span class="pmb-upload-icon"><i class="ti ti-file-description"></i></span>
                                                    <div>
                                                        <h6 class="mb-0 fw-semibold">
                                                            {{ $requirement->nama_dokumen }}
                                                            @if($requirement->is_required)<span class="badge bg-primary-subtle text-primary ms-1">Wajib</span>@endif
                                                        </h6>
                                                        <small class="text-muted">Format: {{ strtoupper(str_replace(',', ', ', $requirement->format_file)) }} · Maks. 10 MB</small>
                                                    </div>
                                                </div>
                                                <span class="badge rounded-pill bg-{{ $docClass }}-subtle text-{{ $docClass }}">{{ $docLabel }}</span>
                                            </div>

                                            @if($uploaded?->catatan_admin)
                                                <div class="alert alert-danger py-2 px-3 small mb-3">
                                                    <i class="ti ti-alert-circle me-1"></i><strong>Catatan Petugas:</strong> {{ $uploaded->catatan_admin }}
                                                </div>
                                            @endif

                                            @if($uploaded)
                                                <a class="btn btn-outline-secondary btn-sm w-100 d-flex align-items-center justify-content-between mb-3" href="{{ route('pmb.documents.download', $uploaded->id) }}">
                                                    <span><i class="ti ti-file-check me-1"></i>Lihat berkas yang sudah diunggah</span>
                                                    <i class="ti ti-download"></i>
                                                </a>
                                            @endif

                                            @if(!$uploaded || $uploaded->status_verifikasi === 'invalid')
                                                <form method="POST" action="{{ route('pmb.documents.upload', [$registration->id, $requirement->id]) }}" enctype="multipart/form-data" class="mt-auto">
                                                    @csrf
                                                    <input class="visually-hidden" id="student-doc-file-{{ $registration->id }}-{{ $requirement->id }}" type="file" name="file" accept="{{ $acceptFormats }}" required data-student-file-input>
                                                    <label class="pmb-upload-dropzone" for="student-doc-file-{{ $registration->id }}-{{ $requirement->id }}" data-student-dropzone>
                                                        <i class="ti ti-cloud-upload pmb-upload-cloud"></i>
                                                        <span data-student-filename>Seret berkas ke sini atau <strong>klik untuk memilih</strong></span>
                                                        <small>{{ strtoupper(str_replace(',', ', ', $requirement->format_file)) }}</small>
                                                    </label>
                                                    <div class="d-flex justify-content-end mt-2">
                                                        <button class="btn btn-primary btn-sm" type="submit"><i class="ti ti-upload me-1"></i>{{ $uploaded ? 'Unggah Ulang Berkas' : 'Unggah Berkas' }}</button>
                                                    </div>
                                                </form>
                                            @else
                                                <div class="alert alert-light border py-2 px-3 small text-muted mb-0 mt-auto">
                                                    <i class="ti ti-lock me-1"></i>Berkas sudah diterima dan tidak perlu diunggah ulang.
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        @if($registration->path?->documentRequirements?->isEmpty())
                        <div class="alert alert-info mb-0" data-roadmap-panel="2" @if($currentRoadmapStep !==2) hidden @endif>Tidak ada berkas persyaratan yang perlu diunggah untuk jalur ini.</div>
                        @endif
                    </div>
                    @empty
                    @if($admissionCards->isNotEmpty())
                    <p class="text-muted mb-0">Belum ada nomor pendaftaran pada akun ini. Pilih salah satu kartu jalur di atas untuk memulai.</p>
                    @else
                    <p class="text-muted mb-0">Belum ada nomor pendaftaran pada akun ini. Kartu jalur akan muncul setelah periode dan biaya pendaftaran tersedia.</p>
                    @endif
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (() => {
        const panels = document.querySelectorAll('[data-roadmap-panel]');
        const tracking = document.getElementById('registration-tracking');
        const roadmapButtons = document.querySelectorAll('[data-roadmap-go]');
        let activeStep = {{ (int) $currentRoadmapStep }};

        const showStep = (step) => {
            activeStep = Number(step);
            panels.forEach((panel) => {
                const isActive = Number(panel.dataset.roadmapPanel) === activeStep;
                panel.hidden = !isActive;
                panel.style.display = isActive ? '' : 'none';
            });
            if (tracking) {
                tracking.hidden = activeStep < 2;
                tracking.style.display = activeStep < 2 ? 'none' : '';
            }
            roadmapButtons.forEach((button) => {
                if (Number(button.dataset.roadmapGo) === activeStep) button.setAttribute('aria-current', 'step');
                else button.removeAttribute('aria-current');
            });
        };
        roadmapButtons.forEach((button) => button.addEventListener('click', () => showStep(button.dataset.roadmapGo)));
        showStep(activeStep);

        document.querySelectorAll('[data-admission-form]').forEach((form) => {
            const periodChoice = form.querySelector('[data-admission-period]');
            const programChoice = form.querySelector('[data-admission-program]');
            const period = form.querySelector('[name="period_id"]');
            const program = form.querySelector('[name="prodi_id"]');
            const feeLabel = form.querySelector('[data-admission-fee]');
            const updatePrograms = (preserveSelection = true) => {
                const selectedPeriod = periodChoice.value;
                const previouslySelected = preserveSelection ? programChoice.value : '';
                let visibleOptions = 0;
                [...programChoice.options].forEach((option, index) => {
                    if (index === 0) return;
                    const matches = option.dataset.period === selectedPeriod;
                    option.hidden = !matches;
                    option.disabled = !matches;
                    if (matches) visibleOptions++;
                });
                programChoice.disabled = !selectedPeriod || visibleOptions === 0;
                programChoice.options[0].textContent = selectedPeriod ? 'Pilih program studi' : 'Pilih periode terlebih dahulu';
                if (!previouslySelected || ![...programChoice.options].some((option) => option.value === previouslySelected && option.dataset.period === selectedPeriod)) {
                    programChoice.value = '';
                } else {
                    programChoice.value = previouslySelected;
                }
                period.value = selectedPeriod;
                program.value = programChoice.value;
                updateFee();
            };
            const updateFee = () => {
                const option = programChoice.selectedOptions[0];
                program.value = option?.value ?? '';
                if (!option || !option.value) {
                    feeLabel.textContent = 'Pilih program studi untuk melihat biaya pendaftaran dan SPP per semester.';
                    return;
                }
                if (option.dataset.feeConfigured === '0') {
                    feeLabel.textContent = 'Biaya pendaftaran & SPP belum ditetapkan Admin (Pendaftaran tetap dapat dilakukan).';
                    return;
                }
                feeLabel.textContent = `Biaya pendaftaran: Rp ${new Intl.NumberFormat('id-ID').format(Number(option.dataset.amount || 0))} · SPP per semester: Rp ${new Intl.NumberFormat('id-ID').format(Number(option.dataset.spp || 0))}`;
            };
            periodChoice.addEventListener('change', () => updatePrograms(false));
            programChoice.addEventListener('change', updateFee);
            updatePrograms(true);
        });

        document.addEventListener('change', (event) => {
            const input = event.target.closest('[data-student-file-input]');
            if (!input) return;
            const zone = input.closest('form')?.querySelector('[data-student-dropzone]');
            const filename = zone?.querySelector('[data-student-filename]');
            const file = input.files?.[0];
            if (filename) filename.textContent = file ? file.name : 'Seret berkas ke sini atau klik untuk memilih';
            zone?.classList.toggle('is-selected', Boolean(file));
        });

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach((eventName) => {
            document.addEventListener(eventName, (event) => {
                const zone = event.target.closest('[data-student-dropzone]');
                if (!zone) return;
                event.preventDefault();
                if (eventName === 'dragenter' || eventName === 'dragover') zone.classList.add('is-dragover');
                if (eventName === 'dragleave' || eventName === 'drop') zone.classList.remove('is-dragover');
                if (eventName === 'drop') {
                    const input = document.getElementById(zone.htmlFor);
                    if (input && event.dataTransfer?.files?.length) {
                        input.files = event.dataTransfer.files;
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                }
            });
        });
    })();
</script>
@endsection
