<?php

namespace App\Http\Controllers;

use App\Models\Pmb\Candidate;
use App\Models\Pmb\CandidateDocument;
use App\Models\Pmb\DocumentRequirement;
use App\Models\Pmb\Fee;
use App\Models\Pmb\LandingSlider;
use App\Models\Pmb\Payment;
use App\Models\Pmb\PaymentInstallment;
use App\Models\Pmb\Path as PmbPath;
use App\Models\Pmb\Period;
use App\Models\Pmb\PeriodPathSchedule;
use App\Models\Pmb\Registration;
use App\Models\Pmb\Referral;
use App\Models\Pmb\ReferralSppRate;
use App\Models\Pmb\StudyProgram;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PmbController extends Controller
{
    public function index(Request $request)
    {
        $referralCode = $request->query('ref');
        if ($referralCode && Referral::where('kode_referral', $referralCode)->where('is_active', true)->exists()) {
            session(['pmb_referral_code' => $referralCode]);
        }

        if ($request->filled('act_as_candidate')) {
            $requestedCandidate = Candidate::find((int) $request->query('act_as_candidate'));
            if ($requestedCandidate && $this->canManageCandidate($request->user(), $requestedCandidate)) {
                session(['pmb_acting_candidate_id' => $requestedCandidate->id]);
                return redirect()->route('pmb.index')->with('success', "Sekarang Anda berperan sebagai mahasiswa: {$requestedCandidate->nama_mahasiswa}.");
            }
            return redirect()->route('pmb.index')->withErrors(['act_as' => 'Anda tidak memiliki akses untuk berperan sebagai mahasiswa tersebut.']);
        }

        $actingContext = $this->resolveActingContext($request);
        $candidate = $actingContext['candidate'];
        $isActingAsCandidate = $actingContext['isActing'];
        $actingTargetEmail = $actingContext['targetEmail'];
        $actingTargetName = $actingContext['targetName'];

        $user = $request->user();
        $canActAsAnyCandidate = $this->canActAsAnyCandidate($user);
        $canActAsReferralCandidate = $this->canActAsReferralCandidate($user);
        $actableCandidates = collect();
        if ($canActAsAnyCandidate) {
            $actableCandidates = Candidate::with(['user', 'registrations' => fn ($q) => $q->with(['period', 'path', 'program1', 'referral.owner'])->latest()])
                ->orderBy('nama_mahasiswa')
                ->get();
        } elseif ($canActAsReferralCandidate) {
            $actableCandidates = Candidate::with(['user', 'registrations' => fn ($q) => $q->with(['period', 'path', 'program1', 'referral.owner'])->latest()])
                ->whereHas('registrations', fn ($q) => $q->where('referral_by', $user->id))
                ->orderBy('nama_mahasiswa')
                ->get();
        }

        $openPathSchedules = PeriodPathSchedule::query()
            ->where('is_active', true)
            ->whereDate('tanggal_mulai', '<=', today())
            ->whereDate('tanggal_selesai', '>=', today())
            ->get()
            ->keyBy(fn ($schedule) => "{$schedule->period_id}:{$schedule->path_id}");
        $periods = Period::query()
            ->where('is_active', true)
            ->whereIn('id', $openPathSchedules->pluck('period_id')->unique())
            ->orderBy('nama_periode')
            ->get();

        if ($request->filled('path_id') && $request->filled('period_id')) {
            session([
                'pmb_selected_path_id' => (string) $request->query('path_id'),
                'pmb_selected_period_id' => (string) $request->query('period_id'),
            ]);
        }
        $selectedPathId = (string) $request->session()->get('pmb_selected_path_id', '');
        $selectedPeriodId = (string) $request->session()->get('pmb_selected_period_id', '');
        $paths = PmbPath::orderBy('nama_jalur')->get();
        $programs = StudyProgram::where('is_active', true)->orderBy('nama_prodi')->get();
        $fees = Fee::with(['period', 'path', 'program'])
            ->get()
            ->keyBy(fn (Fee $fee) => "{$fee->period_id}:{$fee->path_id}:{$fee->program_id}");
        $pricingReferral = Referral::where('kode_referral', $request->session()->get('pmb_referral_code'))
            ->where('is_active', true)->first();
        $referralSppRates = $pricingReferral
            ? ReferralSppRate::where('referral_id', $pricingReferral->id)->pluck('nominal_spp', 'fee_id')
            : collect();
        $admissionCards = $paths->map(function (PmbPath $path) use ($periods, $programs, $fees, $openPathSchedules, $referralSppRates) {
            $options = collect();
            foreach ($periods as $period) {
                $schedule = $openPathSchedules->get("{$period->id}:{$path->id}");
                if (! $schedule) {
                    continue;
                }
                foreach ($programs as $program) {
                    $fee = $fees->get("{$period->id}:{$path->id}:{$program->id}");
                    $options->push([
                        'period_id' => $period->id,
                        'period_name' => $period->nama_periode,
                        'schedule_start' => $schedule->tanggal_mulai->format('d/m/Y'),
                        'schedule_end' => $schedule->tanggal_selesai->format('d/m/Y'),
                        'program_id' => $program->id,
                        'program_name' => $program->nama_prodi.' ('.$program->jenjang.')',
                        'fee_configured' => (bool) $fee,
                        'amount' => $fee ? (float) $fee->nominal_pendaftaran : null,
                        'amount_spp' => $fee ? (float) ($referralSppRates->get($fee->id) ?? $fee->nominal_spp) : null,
                    ]);
                }
            }
            return ['path' => $path, 'options' => $options];
        })->filter(fn ($card) => $card['options']->isNotEmpty())->values();

        $registrations = $candidate
            ? $candidate->registrations()
                ->with(['period', 'path.documentRequirements', 'program1', 'payments.installments', 'documents.requirement'])
                ->latest()
                ->get()
            : collect();
        $profileFields = ['nama_mahasiswa', 'nik', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'handphone', 'jalan', 'kelurahan'];
        $profileComplete = $candidate && collect($profileFields)->every(fn ($field) => filled($candidate->{$field}));
        $agamaOptions = DB::table('agamas')->orderBy('nama_agama')->get();
        $transportOptions = DB::table('alat_transportasis')->orderBy('nama_alat_transportasi')->get();
        $incomeOptions = DB::table('penghasilans')->orderBy('id_penghasilan')->get();
        $educationOptions = DB::table('jenjang_pendidikans')->orderBy('id')->get();
        $jobOptions = DB::table('pekerjaans')->orderBy('nama_pekerjaan')->get();
        $countryOptions = DB::table('negaras')->orderByRaw("CASE WHEN id_negara = 'ID' THEN 0 ELSE 1 END")->orderBy('nama_negara')->get();
        $regionCode = trim((string) old('id_wilayah', $candidate?->id_wilayah ?? ''));
        $candidateRegion = $regionCode !== ''
            ? DB::table('wilayahs')->where('id_wilayah', $regionCode)->first()
            : null;

        return view('pmb.index', compact(
            'candidate',
            'periods',
            'paths',
            'programs',
            'fees',
            'admissionCards',
            'registrations',
            'profileComplete',
            'selectedPathId',
            'selectedPeriodId',
            'agamaOptions',
            'transportOptions',
            'incomeOptions',
            'educationOptions',
            'jobOptions',
            'countryOptions',
            'candidateRegion',
            'isActingAsCandidate',
            'actingTargetEmail',
            'actingTargetName',
            'canActAsAnyCandidate',
            'canActAsReferralCandidate',
            'actableCandidates'
        ));
    }

    public function startActingAsCandidate(Request $request)
    {
        $data = $request->validate([
            'candidate_id' => ['required', 'integer', 'exists:pmb_candidates,id'],
        ]);

        $candidate = Candidate::findOrFail($data['candidate_id']);
        abort_unless($this->canManageCandidate($request->user(), $candidate), 403);

        session(['pmb_acting_candidate_id' => $candidate->id]);

        return redirect()->route('pmb.index')->with('success', "Anda sekarang login/berperan sebagai mahasiswa: {$candidate->nama_mahasiswa}.");
    }

    public function stopActingAsCandidate()
    {
        session()->forget('pmb_acting_candidate_id');

        return redirect()->route('pmb.index')->with('success', 'Anda telah keluar dari mode mahasiswa dan kembali ke akun sendiri.');
    }

    private function canActAsAnyCandidate(User $user): bool
    {
        return $user->can('pmb-access') || $user->can('pmb-manage') || $user->can('pmb-registration-manage');
    }

    private function canActAsReferralCandidate(User $user): bool
    {
        return $user->can('pmb-marketing');
    }

    private function canManageCandidate(User $user, Candidate $candidate): bool
    {
        if ($this->canActAsAnyCandidate($user)) {
            return true;
        }

        if ($this->canActAsReferralCandidate($user)) {
            return $candidate->registrations()->where('referral_by', $user->id)->exists();
        }

        return false;
    }

    private function resolveActingContext(Request $request): array
    {
        $user = $request->user();
        $actingId = session('pmb_acting_candidate_id');

        if ($actingId) {
            $target = Candidate::with('user')->find($actingId);
            if ($target && $this->canManageCandidate($user, $target)) {
                return [
                    'isActing' => true,
                    'candidate' => $target,
                    'targetUserId' => $target->user_id,
                    'targetEmail' => $target->user?->email ?? $target->email ?? $user->email,
                    'targetName' => $target->nama_mahasiswa,
                ];
            }
            session()->forget('pmb_acting_candidate_id');
        }

        $ownCandidate = Candidate::where('user_id', $user->id)->first();

        return [
            'isActing' => false,
            'candidate' => $ownCandidate,
            'targetUserId' => $user->id,
            'targetEmail' => $user->email,
            'targetName' => $ownCandidate?->nama_mahasiswa ?? $user->name,
        ];
    }

    public function searchWilayah(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $page = max(1, (int) $request->query('page', 1));

        if (mb_strlen($term) < 2) {
            return response()->json(['results' => [], 'pagination' => ['more' => false]]);
        }

        $regions = DB::table('wilayahs')
            ->where('id_negara', 'ID')
            ->where('id_level_wilayah', '3')
            ->where(function ($query) use ($term) {
                $query->where('nama_wilayah', 'like', '%'.$term.'%')
                    ->orWhere('id_wilayah', 'like', $term.'%');
            })
            ->orderBy('nama_wilayah')
            ->offset(($page - 1) * 20)
            ->limit(21)
            ->get(['id_wilayah as id', 'nama_wilayah as text']);

        return response()->json([
            'results' => $regions->take(20)->values(),
            'pagination' => ['more' => $regions->count() > 20],
        ]);
    }

    public function validateProfileField(Request $request)
    {
        $field = (string) $request->input('field', '');
        $value = trim((string) $request->input('value', ''));

        if (! in_array($field, ['rt', 'rw', 'nik', 'nik_ayah', 'nik_ibu'], true)) {
            return response()->json(['valid' => false, 'message' => 'Kolom validasi tidak dikenali.'], 422);
        }

        if ($value === '') {
            return response()->json(['valid' => true, 'empty' => true, 'message' => '']);
        }

        if (in_array($field, ['rt', 'rw'], true)) {
            $isValid = preg_match('/^[0-9]{1,2}$/', $value) === 1;
            $label = strtoupper($field);

            return response()->json([
                'valid' => $isValid,
                'message' => $isValid
                    ? "{$label} sesuai (maksimal 2 digit)."
                    : "{$label} maksimal 2 digit angka (contoh: 01 atau 99).",
            ]);
        }

        $isValid = preg_match('/^[0-9]{16}$/', $value) === 1;
        $len = mb_strlen($value);

        return response()->json([
            'valid' => $isValid,
            'message' => $isValid
                ? 'Jumlah NIK sesuai (16 angka).'
                : "Jumlah NIK harus tepat 16 angka (saat ini {$len} karakter).",
        ]);
    }

    public function saveCandidateProfile(Request $request)
    {
        $data = $request->validate([
            'nama_mahasiswa' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'digits:16'],
            'nisn' => ['nullable', 'string', 'max:20'],
            'npwp' => ['nullable', 'string', 'max:25'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'id_agama' => ['nullable', Rule::exists('agamas', 'id_agama')],
            'id_alat_transportasi' => ['nullable', Rule::exists('alat_transportasis', 'id_alat_transportasi')],
            'handphone' => ['nullable', 'string', 'max:20'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'jalan' => ['nullable', 'string', 'max:255'],
            'dusun' => ['nullable', 'string', 'max:255'],
            'rt' => ['nullable', 'regex:/^[0-9]{1,2}$/'],
            'rw' => ['nullable', 'regex:/^[0-9]{1,2}$/'],
            'kelurahan' => ['nullable', 'string', 'max:255'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'id_wilayah' => ['nullable', Rule::exists('wilayahs', 'id_wilayah')->where('id_negara', 'ID')->where('id_level_wilayah', '3')],
            'id_negara' => ['nullable', Rule::exists('negaras', 'id_negara')],
            'nomor_daftar_kip' => ['nullable', 'string', 'max:90'],
            'nomor_kip' => ['nullable', 'string', 'max:50'],
            'nomor_kks' => ['nullable', 'string', 'max:50'],
            'nomor_kps' => ['nullable', 'string', 'max:50'],
            'penerima_kps' => ['nullable', 'boolean'],
            'terdaftar_dtks' => ['nullable', 'boolean'],
            'nama_ayah' => ['nullable', 'string', 'max:255'],
            'nik_ayah' => ['nullable', 'required_with:nama_ayah', 'digits:16'],
            'tanggal_lahir_ayah' => ['nullable', 'required_with:nama_ayah', 'date', 'before:today'],
            'id_pendidikan_ayah' => ['nullable', 'required_with:nama_ayah', Rule::exists('jenjang_pendidikans', 'id_jenjang_didik')],
            'nama_pendidikan_ayah' => ['nullable', 'string', 'max:255'],
            'id_pekerjaan_ayah' => ['nullable', 'required_with:nama_ayah', Rule::exists('pekerjaans', 'id_pekerjaan')],
            'nama_pekerjaan_ayah' => ['nullable', 'string', 'max:255'],
            'id_penghasilan_ayah' => ['nullable', 'required_with:nama_ayah', Rule::exists('penghasilans', 'id_penghasilan')],
            'nama_penghasilan_ayah' => ['nullable', 'string', 'max:255'],
            'nama_ibu_kandung' => ['required', 'string', 'max:255'],
            'nik_ibu' => ['nullable', 'required_with:nama_ibu_kandung', 'digits:16'],
            'tanggal_lahir_ibu' => ['nullable', 'required_with:nama_ibu_kandung', 'date', 'before:today'],
            'id_pendidikan_ibu' => ['nullable', 'required_with:nama_ibu_kandung', Rule::exists('jenjang_pendidikans', 'id_jenjang_didik')],
            'nama_pendidikan_ibu' => ['nullable', 'string', 'max:255'],
            'id_pekerjaan_ibu' => ['nullable', 'required_with:nama_ibu_kandung', Rule::exists('pekerjaans', 'id_pekerjaan')],
            'nama_pekerjaan_ibu' => ['nullable', 'string', 'max:255'],
            'id_penghasilan_ibu' => ['nullable', 'required_with:nama_ibu_kandung', Rule::exists('penghasilans', 'id_penghasilan')],
            'nama_penghasilan_ibu' => ['nullable', 'string', 'max:255'],
            'nama_wali' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir_wali' => ['nullable', 'date', 'before:today'],
            'id_pendidikan_wali' => ['nullable', Rule::exists('jenjang_pendidikans', 'id_jenjang_didik')],
            'nama_pendidikan_wali' => ['nullable', 'string', 'max:255'],
            'id_pekerjaan_wali' => ['nullable', Rule::exists('pekerjaans', 'id_pekerjaan')],
            'nama_pekerjaan_wali' => ['nullable', 'string', 'max:255'],
            'id_penghasilan_wali' => ['nullable', Rule::exists('penghasilans', 'id_penghasilan')],
            'nama_penghasilan_wali' => ['nullable', 'string', 'max:255'],
        ], [
            'nik.digits' => 'NIK mahasiswa harus terdiri dari 16 angka.',
            'rt.regex' => 'RT maksimal 2 digit angka (contoh: 01 atau 99).',
            'rw.regex' => 'RW maksimal 2 digit angka (contoh: 01 atau 99).',
            'nik_ayah.digits' => 'NIK ayah harus terdiri dari 16 angka.',
            'nik_ayah.required_with' => 'NIK ayah wajib diisi jika nama ayah diisi.',
            'tanggal_lahir_ayah.required_with' => 'Tanggal lahir ayah wajib diisi jika nama ayah diisi.',
            'id_pendidikan_ayah.required_with' => 'Pendidikan ayah wajib dipilih jika nama ayah diisi.',
            'id_pekerjaan_ayah.required_with' => 'Pekerjaan ayah wajib dipilih jika nama ayah diisi.',
            'id_penghasilan_ayah.required_with' => 'Penghasilan ayah wajib dipilih jika nama ayah diisi.',
            'nama_ibu_kandung.required' => 'Nama ibu kandung wajib diisi.',
            'nik_ibu.digits' => 'NIK ibu harus terdiri dari 16 angka.',
            'nik_ibu.required_with' => 'NIK ibu wajib diisi jika nama ibu kandung diisi.',
            'tanggal_lahir_ibu.required_with' => 'Tanggal lahir ibu wajib diisi jika nama ibu kandung diisi.',
            'id_pendidikan_ibu.required_with' => 'Pendidikan ibu wajib dipilih jika nama ibu kandung diisi.',
            'id_pekerjaan_ibu.required_with' => 'Pekerjaan ibu wajib dipilih jika nama ibu kandung diisi.',
            'id_penghasilan_ibu.required_with' => 'Penghasilan ibu wajib dipilih jika nama ibu kandung diisi.',
        ]);

        $data['penerima_kps'] = $request->boolean('penerima_kps');
        $data['terdaftar_dtks'] = $request->boolean('terdaftar_dtks');
        foreach (['ayah', 'ibu', 'wali'] as $parent) {
            $eduId = $data['id_pendidikan_'.$parent] ?? null;
            $data['nama_pendidikan_'.$parent] = $eduId
                ? DB::table('jenjang_pendidikans')->where('id_jenjang_didik', $eduId)->value('nama_jenjang_didik')
                : null;

            $jobId = $data['id_pekerjaan_'.$parent] ?? null;
            $data['nama_pekerjaan_'.$parent] = $jobId
                ? DB::table('pekerjaans')->where('id_pekerjaan', $jobId)->value('nama_pekerjaan')
                : null;

            $incomeId = $data['id_penghasilan_'.$parent] ?? null;
            $data['nama_penghasilan_'.$parent] = $incomeId
                ? DB::table('penghasilans')->where('id_penghasilan', $incomeId)->value('nama_penghasilan')
                : null;
        }

        $actingContext = $this->resolveActingContext($request);
        if ($actingContext['isActing'] && $actingContext['candidate']) {
            $actingContext['candidate']->update($data);
        } else {
            Candidate::updateOrCreate(
                ['user_id' => $request->user()->id],
                array_merge($data, ['email' => $request->user()->email])
            );
        }

        return redirect()->route('pmb.index')->with('success', 'Data diri berhasil disimpan. Anda dapat melanjutkan ke tahap pendaftaran.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'period_id' => ['required', Rule::exists('pmb_periods', 'id')->where('is_active', true)],
            'path_id' => ['required', 'exists:pmb_paths,id'],
            'prodi_id' => [
                'required',
                Rule::exists('pmb_study_programs', 'id')->where('is_active', true),
            ],
            'referral_code' => ['nullable', 'string', Rule::exists('pmb_referrals', 'kode_referral')->where('is_active', true)],
        ], [
            'period_id.exists' => 'Periode pendaftaran tidak aktif atau sudah di luar jadwal.',
        ]);

        $actingContext = $this->resolveActingContext($request);
        $candidate = $actingContext['candidate'];
        $profileFields = ['nama_mahasiswa', 'nik', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'handphone', 'jalan', 'kelurahan'];
        if (! $candidate || ! collect($profileFields)->every(fn ($field) => filled($candidate->{$field}))) {
            return back()->withErrors(['profile' => 'Lengkapi dan simpan data diri terlebih dahulu sebelum memilih jalur pendaftaran.']);
        }

        $period = Period::find($data['period_id']);
        if (! $period || ! $period->is_active) {
            return back()->withInput()->withErrors([
                'period_id' => 'Periode pendaftaran tidak aktif.',
            ]);
        }

        $program = StudyProgram::whereKey($data['prodi_id'])->where('is_active', true)->exists();
        if (! $program) {
            return back()->withInput()->withErrors([
                'prodi_id' => 'Program studi yang dipilih sedang tidak aktif.',
            ]);
        }

        $fee = Fee::where('period_id', $data['period_id'])
            ->where('path_id', $data['path_id'])
            ->where('program_id', $data['prodi_id'])
            ->first();

        $referralCode = $data['referral_code'] ?? $request->session()->get('pmb_referral_code');
        $pricingReferral = $referralCode
            ? Referral::where('kode_referral', $referralCode)->where('is_active', true)->first()
            : null;
        if (! $pricingReferral && $candidate->referral_id) {
            $pricingReferral = Referral::whereKey($candidate->referral_id)->where('is_active', true)->first();
        }
        if (! $pricingReferral && $actingContext['isActing'] && $this->canActAsReferralCandidate($request->user())) {
            $pricingReferral = Referral::where('owner_id', $request->user()->id)->where('is_active', true)->first();
        }
        $nominalSpp = ($fee && $pricingReferral)
            ? ReferralSppRate::where('referral_id', $pricingReferral->id)->where('fee_id', $fee->id)->value('nominal_spp')
            : null;
        $nominalSpp = $fee ? ($nominalSpp ?? $fee->nominal_spp) : null;

        $pathSchedule = PeriodPathSchedule::where('period_id', $data['period_id'])
            ->where('path_id', $data['path_id'])
            ->where('is_active', true)
            ->whereDate('tanggal_mulai', '<=', today())
            ->whereDate('tanggal_selesai', '>=', today())
            ->first();
        if (! $pathSchedule) {
            return back()->withInput()->withErrors([
                'path_id' => 'Jadwal pendaftaran untuk jalur ini belum dibuka atau sudah ditutup.',
            ]);
        }

        $existingRegistration = $candidate->registrations()
            ->with('payments')
            ->where('period_id', $data['period_id'])
            ->first();
        $changingSelection = $existingRegistration && (
            (string) $existingRegistration->path_id !== (string) $data['path_id']
            || (string) $existingRegistration->prodi_id_1 !== (string) $data['prodi_id']
        );
        $hadExistingRegistration = (bool) $existingRegistration;
        if ($changingSelection && (
            $existingRegistration->status !== 'draft'
            || $existingRegistration->payments->contains(fn (Payment $payment) => $payment->status !== 'pending' || filled($payment->file_bukti_bayar))
        )) {
            return back()->withErrors([
                'path_id' => 'Pilihan jalur atau program tidak dapat diubah karena pendaftaran atau pembayarannya sudah diproses.',
            ]);
        }

        $registration = DB::transaction(function () use ($data, $fee, $candidate, $existingRegistration, $changingSelection, $nominalSpp, $pricingReferral) {
            if ($existingRegistration) {
                if ($changingSelection) {
                    $existingRegistration->update([
                        'path_id' => $data['path_id'],
                        'prodi_id_1' => $data['prodi_id'],
                        'nominal_spp' => $nominalSpp,
                    ]);
                    if ($fee) {
                        $existingRegistration->payments()->updateOrCreate(
                            ['jenis_tagihan' => 'pendaftaran'],
                            [
                                'nominal_tagihan' => $fee->nominal_pendaftaran,
                                'status' => (float) $fee->nominal_pendaftaran === 0.0 ? 'lunas' : 'pending',
                                'file_bukti_bayar' => null,
                                'verified_by' => null,
                            ]
                        );
                    } else {
                        $existingRegistration->payments()
                            ->where('jenis_tagihan', 'pendaftaran')
                            ->where('status', 'pending')
                            ->whereNull('file_bukti_bayar')
                            ->delete();
                    }
                }
                return $existingRegistration;
            }

            $existing = $candidate->registrations()
                ->where('period_id', $data['period_id'])
                ->first();

            if ($existing) {
                return $existing;
            }

            $registration = $candidate->registrations()->create([
                'period_id' => $data['period_id'],
                'input_by' => auth()->id(),
                'path_id' => $data['path_id'],
                'prodi_id_1' => $data['prodi_id'],
                'nomor_pendaftaran' => 'PMB-'.now()->format('Y').'-'.Str::upper(Str::random(8)),
                'status' => 'draft',
                'nominal_spp' => $nominalSpp,
                'referral_id' => $pricingReferral?->id,
                'referral_by' => $pricingReferral?->owner_id,
            ]);

            if ($fee) {
                $registration->payments()->create([
                    'jenis_tagihan' => 'pendaftaran',
                    'nominal_tagihan' => $fee->nominal_pendaftaran,
                    'status' => (float) $fee->nominal_pendaftaran === 0.0 ? 'lunas' : 'pending',
                ]);
            }

            return $registration;
        });

        session()->forget(['pmb_referral_code', 'pmb_selected_path_id', 'pmb_selected_period_id']);

        return redirect()
            ->route('pmb.index')
            ->with('success', $changingSelection
                ? "Pilihan jalur dan program pada pendaftaran {$registration->nomor_pendaftaran} berhasil diperbarui."
                : ($hadExistingRegistration
                    ? "Pendaftaran {$registration->nomor_pendaftaran} sudah tercatat."
                    : "Pendaftaran {$registration->nomor_pendaftaran} berhasil dibuat."));
    }

    public function uploadPaymentProof(Request $request, int $registrationId, int $paymentId)
    {
        $data = $request->validate([
            'nominal_bayar' => ['nullable', 'numeric', 'min:1'],
            'bukti_bayar' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $actingContext = $this->resolveActingContext($request);
        $registration = Registration::whereKey($registrationId)
            ->where(function ($query) use ($actingContext) {
                if ($actingContext['isActing'] && $actingContext['candidate']) {
                    $query->where('candidate_id', $actingContext['candidate']->id);
                } else {
                    $query->whereHas('candidate', fn ($q) => $q->where('user_id', auth()->id()));
                }
            })
            ->firstOrFail();
        $payment = $registration->payments()->with('installments')->findOrFail($paymentId);

        if ($payment->status === 'lunas') {
            return back()->withErrors([
                'bukti_bayar' => 'Tagihan ini sudah lunas.',
            ]);
        }

        $available = $payment->availableInstallmentAmount();
        if ($available <= 0) {
            return back()->withErrors([
                'nominal_bayar' => 'Seluruh sisa tagihan sudah memiliki pembayaran yang sedang menunggu verifikasi.',
            ]);
        }

        $nominalBayar = filled($data['nominal_bayar'] ?? null)
            ? (float) $data['nominal_bayar']
            : $available;
        $minPayable = $payment->minimumPayableAmount();
        if ($nominalBayar < $minPayable) {
            $minMessage = $payment->isInitialPayment()
                ? 'Pembayaran awal minimal 50% dari biaya pendaftaran (Rp '.number_format($minPayable, 0, ',', '.').').'
                : 'Nominal pembayaran minimal Rp '.number_format($minPayable, 0, ',', '.').'.';

            return back()->withErrors(['nominal_bayar' => $minMessage])->withInput();
        }
        if ($nominalBayar > $available) {
            return back()->withErrors([
                'nominal_bayar' => 'Nominal pembayaran melebihi sisa tagihan yang tersedia (Rp '.number_format($available, 0, ',', '.').').',
            ])->withInput();
        }

        $path = $data['bukti_bayar']->store('pmb/payment-proofs', 'local');

        $installment = DB::transaction(function () use ($payment, $path, $registration, $nominalBayar, $data) {
            $installment = $payment->installments()->create([
                'nomor_kwitansi' => PaymentInstallment::generateReceiptNumber(),
                'nominal_bayar' => $nominalBayar,
                'metode_pembayaran' => 'transfer',
                'tanggal_bayar' => now(),
                'file_bukti_bayar' => $path,
                'catatan' => $data['catatan'] ?? null,
                'status' => 'menunggu_verifikasi',
                'created_by' => auth()->id(),
            ]);

            $payment->syncFromInstallments();
            if ($registration->status === 'draft') {
                $registration->update(['status' => 'berkas_masuk']);
            }

            return $installment;
        });

        $candidateName = $registration->candidate?->nama_mahasiswa ?? 'Calon Mahasiswa';
        PaymentInstallment::notifyPaymentReviewers(
            'Bukti Transfer PMB Baru',
            "{$candidateName} ({$registration->nomor_pendaftaran}) mengunggah bukti pembayaran Rp ".number_format($nominalBayar, 0, ',', '.')." ({$installment->nomor_kwitansi}).",
            'warning'
        );

        return redirect()->route('pmb.index')->with('success', 'Bukti pembayaran berhasil dikirim dengan kwitansi '.$installment->nomor_kwitansi.'.');
    }

    public function adminIndex()
    {
        abort_unless(
            auth()->user()->can('pmb-access')
                || auth()->user()->can('pmb-manage')
                || auth()->user()->can('pmb-review')
                || auth()->user()->can('pmb-payment-review'),
            403
        );

        return view('admin.pmb.index', ['section' => 'overview']);
    }

    public function adminSection(Request $request, string $section)
    {
        $allowed = ['registrations', 'periods', 'paths', 'programs', 'fees', 'referrals', 'requirements', 'sliders', 'marketing', 'payments'];
        abort_unless(in_array($section, $allowed, true), 404);

        $user = $request->user();
        $canViewRegistrations = $user->can('pmb-access') || $user->can('pmb-manage')
            || $user->can('pmb-review') || $user->can('pmb-payment-review');
        abort_unless(
            $section === 'registrations' ? $canViewRegistrations
                : ($section === 'payments' ? $user->can('pmb-payment-review')
                    : ($section === 'marketing' ? $user->can('pmb-marketing')
                        : ($section === 'overview' || $user->can('pmb-manage')))),
            403
        );

        return view('admin.pmb.index', compact('section'));
    }

    public function adminData(Request $request, string $section)
    {
        $user = $request->user();
        $canManage = $user->can('pmb-manage');
        $canReview = $user->can('pmb-review');
        $canReviewPayment = $user->can('pmb-payment-review');
        $canViewRegistrations = $user->can('pmb-access') || $canManage || $canReview || $canReviewPayment;

        if ($section === 'payments') {
            abort_unless($canReviewPayment, 403);

            $periodId = $request->integer('period_id') ?: null;
            $pathId = $request->integer('path_id') ?: null;
            $statusFilter = $request->string('status')->toString();
            if (! in_array($statusFilter, ['all', 'menunggu_verifikasi', 'lunas', 'ditolak'], true)) {
                $statusFilter = 'all';
            }

            $payments = Payment::with([
                'registration.candidate',
                'registration.period',
                'registration.path',
                'registration.program1',
                'installments.createdBy',
                'installments.verifiedBy',
                'verifiedBy',
            ])
                ->whereHas('registration', function ($query) use ($periodId, $pathId) {
                    if ($periodId) {
                        $query->where('period_id', $periodId);
                    }
                    if ($pathId) {
                        $query->where('path_id', $pathId);
                    }
                })
                ->get();

            $totalRevenue = 0.0;
            $totalPending = 0.0;
            $totalTagihan = 0.0;
            $pendingCount = 0;
            $verifiedCount = 0;
            $paymentItems = collect();

            foreach ($payments as $payment) {
                $totalTagihan += (float) $payment->nominal_tagihan;
                $totalRevenue += $payment->paidAmount();

                if ($payment->installments->isNotEmpty()) {
                    foreach ($payment->installments as $installment) {
                        if ($installment->status === 'menunggu_verifikasi') {
                            $totalPending += (float) $installment->nominal_bayar;
                            $pendingCount++;
                        } elseif ($installment->status === 'lunas') {
                            $verifiedCount++;
                        }

                        if ($statusFilter === 'all' || $installment->status === $statusFilter) {
                            $paymentItems->push((object) [
                                'kind' => 'installment',
                                'id' => $installment->id,
                                'receipt_number' => $installment->nomor_kwitansi,
                                'receipt_url' => route('admin.pmb.installments.receipt', $installment->id),
                                'proof_url' => $installment->file_bukti_bayar ? route('admin.pmb.installments.proof', $installment->id) : null,
                                'verify_url' => route('admin.pmb.installments.verify', $installment->id),
                                'amount' => (float) $installment->nominal_bayar,
                                'status' => $installment->status,
                                'notes' => $installment->catatan,
                                'date' => $installment->tanggal_bayar ?? $installment->created_at,
                                'payment' => $payment,
                                'registration' => $payment->registration,
                            ]);
                        }
                    }
                } elseif ($payment->file_bukti_bayar || $payment->status !== 'pending') {
                    if ($payment->status === 'menunggu_verifikasi') {
                        $totalPending += (float) $payment->nominal_tagihan;
                        $pendingCount++;
                    } elseif ($payment->status === 'lunas') {
                        $verifiedCount++;
                    }

                    if ($statusFilter === 'all' || $payment->status === $statusFilter) {
                        $paymentItems->push((object) [
                            'kind' => 'payment',
                            'id' => $payment->id,
                            'receipt_number' => null,
                            'receipt_url' => null,
                            'proof_url' => $payment->file_bukti_bayar ? route('pmb.payments.download', $payment->id) : null,
                            'verify_url' => route('admin.pmb.payments.verify', $payment->id),
                            'amount' => (float) $payment->nominal_tagihan,
                            'status' => $payment->status,
                            'notes' => null,
                            'date' => $payment->updated_at ?? $payment->created_at,
                            'payment' => $payment,
                            'registration' => $payment->registration,
                        ]);
                    }
                }
            }

            $totalRemaining = max(0.0, $totalTagihan - $totalRevenue);
            $paymentItems = $paymentItems
                ->sortBy(fn ($item) => ($item->status === 'menunggu_verifikasi' ? '0_' : '1_').str_pad((string) (9999999999 - ($item->date?->timestamp ?? 0)), 10, '0', STR_PAD_LEFT))
                ->values();

            $periods = Period::orderByDesc('is_active')->orderBy('nama_periode')->get();
            $paths = PmbPath::orderBy('nama_jalur')->get();

            return response()->json([
                'html' => view('admin.pmb.sections.payments', compact(
                    'paymentItems',
                    'periods',
                    'paths',
                    'periodId',
                    'pathId',
                    'statusFilter',
                    'totalRevenue',
                    'totalPending',
                    'totalRemaining',
                    'pendingCount',
                    'verifiedCount'
                ))->render(),
            ]);
        }

        if ($section === 'marketing') {
            abort_unless($user->can('pmb-marketing'), 403);
            $referral = Referral::where('owner_id', $user->id)->where('is_active', true)->first();
            $fees = Fee::with(['period', 'path.documentRequirements', 'program'])
                ->whereHas('period', fn ($query) => $query->where('is_active', true))
                ->whereExists(fn ($query) => $query->selectRaw('1')
                    ->from('pmb_period_path_schedules as schedules')
                    ->whereColumn('schedules.period_id', 'pmb_fees.period_id')
                    ->whereColumn('schedules.path_id', 'pmb_fees.path_id')
                    ->where('schedules.is_active', true)
                    ->whereDate('schedules.tanggal_mulai', '<=', today())
                    ->whereDate('schedules.tanggal_selesai', '>=', today()))
                ->whereHas('program', fn ($query) => $query->where('is_active', true))
                ->orderBy('period_id')->orderBy('path_id')->get();
            $registrations = Registration::with(['candidate.claim', 'period', 'path', 'program1', 'documents', 'payments.installments'])
                ->where('referral_by', $user->id)->latest()->get();

            $marketingStages = collect([
                'draft' => 'Draft', 'berkas_masuk' => 'Berkas masuk', 'review' => 'Dalam review',
                'sudah_ujian' => 'Sudah ujian', 'lulus' => 'Lulus', 'diterima' => 'Diterima',
                'ditolak' => 'Ditolak', 'mundur' => 'Mundur',
            ])->map(fn ($label, $status) => [
                'status' => $status,
                'label' => $label,
                'total' => $registrations->where('status', $status)->count(),
            ])->values();
            $marketingProgramDistribution = $registrations
                ->groupBy(fn ($registration) => $registration->program1?->nama_prodi ?: 'Belum dipilih')
                ->map(fn ($items, $label) => ['label' => $label, 'total' => $items->count()])
                ->sortByDesc('total')->values();
            $marketingPendingClaims = $registrations->filter(fn ($registration) =>
                ! $registration->candidate?->user_id && ! $registration->candidate?->claim?->claimed_at
            )->count();
            $marketingDocumentFixCount = $registrations->filter(fn ($registration) =>
                $registration->documents->contains(fn ($document) => $document->status_verifikasi === 'invalid')
            )->count();
            $marketingPaymentRejectedCount = $registrations->filter(fn ($registration) =>
                $registration->payments->contains(fn ($payment) => $payment->status === 'ditolak')
            )->count();
            $agamaOptions = DB::table('agamas')->orderBy('nama_agama')->get();
            $transportOptions = DB::table('alat_transportasis')->orderBy('nama_alat_transportasi')->get();
            $incomeOptions = DB::table('penghasilans')->orderBy('id_penghasilan')->get();
            $educationOptions = DB::table('jenjang_pendidikans')->orderBy('id')->get();
            $jobOptions = DB::table('pekerjaans')->orderBy('nama_pekerjaan')->get();
            $countryOptions = DB::table('negaras')->orderByRaw("CASE WHEN id_negara = 'ID' THEN 0 ELSE 1 END")->orderBy('nama_negara')->get();

            return response()->json([
                'html' => view('admin.pmb.sections.marketing', compact(
                    'referral', 'fees', 'registrations', 'marketingStages', 'marketingProgramDistribution',
                    'marketingPendingClaims', 'marketingDocumentFixCount', 'marketingPaymentRejectedCount',
                    'agamaOptions', 'transportOptions', 'incomeOptions', 'educationOptions', 'jobOptions', 'countryOptions'
                ))->render(),
            ]);
        }

        if ($section === 'overview') {
            abort_unless($canViewRegistrations, 403);

            $periodId = $request->integer('period_id') ?: null;
            $pathId = $request->integer('path_id') ?: null;
            $periods = Period::orderByDesc('tanggal_mulai')->get();
            $paths = PmbPath::orderBy('nama_jalur')->get();

            $filteredRegistrationsQuery = Registration::query()
                ->when($periodId, fn ($q) => $q->where('period_id', $periodId))
                ->when($pathId, fn ($q) => $q->where('path_id', $pathId));

            $registrationCounts = (clone $filteredRegistrationsQuery)
                ->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');
            $paymentCounts = Payment::query()
                ->when($periodId || $pathId, fn ($q) => $q->whereHas('registration', function ($regQuery) use ($periodId, $pathId) {
                    $regQuery->when($periodId, fn ($r) => $r->where('period_id', $periodId))
                        ->when($pathId, fn ($r) => $r->where('path_id', $pathId));
                }))
                ->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            $filteredRegistrations = (clone $filteredRegistrationsQuery)
                ->with(['path:id,nama_jalur', 'payments.installments'])
                ->get(['id', 'path_id', 'prodi_id_1', 'status']);
            $registrationsByProdi = $filteredRegistrations->groupBy('prodi_id_1');

            $programStats = StudyProgram::orderBy('nama_prodi')->get()->map(function (StudyProgram $program) use ($registrationsByProdi) {
                $items = $registrationsByProdi->get($program->id, collect());
                $verifiedRevenue = (float) $items->sum(fn ($reg) => $reg->payments->sum(fn ($payment) => $payment->paidAmount()));
                $totalBilled = (float) $items->sum(fn ($reg) => $reg->payments->sum('nominal_tagihan'));
                $pathBreakdown = $items->groupBy(fn ($reg) => $reg->path?->nama_jalur ?: 'Tanpa Jalur')
                    ->map(fn ($pathItems, $pathName) => [
                        'nama_jalur' => $pathName,
                        'total' => $pathItems->count(),
                        'lulus_diterima' => $pathItems->whereIn('status', ['lulus', 'diterima'])->count(),
                    ])
                    ->sortByDesc('total')
                    ->values()
                    ->all();

                return [
                    'id' => $program->id,
                    'kode_prodi' => $program->kode_prodi,
                    'nama_prodi' => $program->nama_prodi,
                    'jenjang' => $program->jenjang,
                    'is_active' => (bool) $program->is_active,
                    'total_pendaftar' => $items->count(),
                    'lulus_diterima' => $items->whereIn('status', ['lulus', 'diterima'])->count(),
                    'diterima' => $items->where('status', 'diterima')->count(),
                    'total_terverifikasi' => $verifiedRevenue,
                    'total_tagihan' => $totalBilled,
                    'path_breakdown' => $pathBreakdown,
                ];
            })->sortByDesc('total_pendaftar')->values();

            $activePeriod = Period::where('is_active', true)->first();
            $openSchedulesCount = $activePeriod
                ? PeriodPathSchedule::where('period_id', $activePeriod->id)->where('is_active', true)->count()
                : 0;
            $configuredFeesCount = $activePeriod
                ? Fee::where('period_id', $activePeriod->id)->count()
                : 0;
            $requirementsCount = DocumentRequirement::count();
            $pathsCount = PmbPath::count();
            $candidateProfilesCount = Candidate::count();
            $candidateProfilesWithoutRegistrationCount = Candidate::whereDoesntHave('registrations')->count();

            $chartLabels = $programStats->map(fn ($item) => $item['nama_prodi'].' ('.$item['jenjang'].')')->values()->all();
            $chartRegistrations = $programStats->pluck('total_pendaftar')->values()->all();
            $chartAccepted = $programStats->pluck('lulus_diterima')->values()->all();
            $chartRevenue = $programStats->pluck('total_terverifikasi')->values()->all();
            if (! $periodId && ! $pathId) {
                $chartLabels[] = 'Baru Isi Data Diri (Belum Pilih Prodi & Jalur)';
                $chartRegistrations[] = $candidateProfilesWithoutRegistrationCount;
                $chartAccepted[] = 0;
                $chartRevenue[] = 0;
            }

            return response()->json([
                'html' => view('admin.pmb.sections.overview', compact(
                    'registrationCounts', 'paymentCounts', 'activePeriod',
                    'openSchedulesCount', 'configuredFeesCount', 'requirementsCount', 'pathsCount',
                    'candidateProfilesCount', 'candidateProfilesWithoutRegistrationCount',
                    'periods', 'paths', 'periodId', 'pathId', 'programStats'
                ))->render(),
                'chart' => [
                    'labels' => ['Draft', 'Berkas masuk', 'Review', 'Sudah ujian', 'Lulus', 'Diterima', 'Ditolak', 'Mundur'],
                    'series' => [
                        (int) ($registrationCounts['draft'] ?? 0),
                        (int) ($registrationCounts['berkas_masuk'] ?? 0),
                        (int) ($registrationCounts['review'] ?? 0),
                        (int) ($registrationCounts['sudah_ujian'] ?? 0),
                        (int) ($registrationCounts['lulus'] ?? 0),
                        (int) ($registrationCounts['diterima'] ?? 0),
                        (int) ($registrationCounts['ditolak'] ?? 0),
                        (int) ($registrationCounts['mundur'] ?? 0),
                    ],
                ],
                'programChart' => [
                    'labels' => $chartLabels,
                    'registrations' => $chartRegistrations,
                    'accepted' => $chartAccepted,
                    'revenue' => $chartRevenue,
                ],
            ]);
        }

        if ($section === 'registrations') {
            abort_unless($canViewRegistrations, 403);
            $registrations = Registration::with([
                'candidate.user', 'period', 'path', 'program1', 'payments.installments', 'documents.requirement', 'referral.owner',
            ])->latest()->get();
            $candidates = Candidate::with([
                'user',
                'claim',
                'referral.owner',
                'registrations' => fn ($q) => $q->with(['period', 'path', 'program1', 'referral.owner', 'inputBy'])->latest(),
            ])->latest('updated_at')->get();
            $referrals = Referral::with('owner')->where('is_active', true)->orderBy('kode_referral')->get();
            $periods = Period::orderByDesc('tanggal_mulai')->get();
            $paths = PmbPath::orderBy('nama_jalur')->get();
            $programs = StudyProgram::orderBy('nama_prodi')->get();
            return response()->json([
                'html' => view('admin.pmb.sections.registrations', compact('registrations', 'candidates', 'referrals', 'periods', 'paths', 'programs'))->render(),
            ]);
        }

        abort_unless($canManage, 403);

        $html = match ($section) {
            'periods' => view('admin.pmb.sections.periods', [
                'periods' => Period::orderByDesc('tanggal_mulai')->get(),
                'paths' => PmbPath::orderBy('nama_jalur')->get(),
                'programs' => StudyProgram::where('is_active', true)->orderBy('nama_prodi')->get(),
                'schedulesByPeriod' => PeriodPathSchedule::with('path')->get()->groupBy('period_id'),
                'feesByPeriod' => Fee::all()->groupBy('period_id'),
            ])->render(),
            'paths' => view('admin.pmb.sections.paths', [
                'paths' => PmbPath::orderBy('nama_jalur')->get(),
            ])->render(),
            'programs' => view('admin.pmb.sections.programs', [
                'programs' => StudyProgram::orderBy('nama_prodi')->get(),
            ])->render(),
            'sliders' => view('admin.pmb.sections.sliders', [
                'sliders' => LandingSlider::orderBy('sort_order')->orderByDesc('id')->get(),
            ])->render(),
            'fees' => (function () {
                $periods = Period::orderByDesc('tanggal_mulai')->get();
                $paths = PmbPath::orderBy('nama_jalur')->get();
                $programs = StudyProgram::orderBy('nama_prodi')->get();
                $fees = Fee::with(['period', 'path', 'program'])
                    ->orderBy('period_id')->orderBy('path_id')->get();
                $schedules = PeriodPathSchedule::with(['period', 'path'])
                    ->orderByDesc('period_id')->orderBy('path_id')->get();
                $registrationCounts = Registration::query()
                    ->select('period_id', 'path_id', DB::raw('count(*) as total'))
                    ->groupBy('period_id', 'path_id')
                    ->get()
                    ->mapWithKeys(fn ($row) => ["{$row->period_id}:{$row->path_id}" => (int) $row->total]);

                return view('admin.pmb.sections.fees', compact(
                    'periods', 'paths', 'programs', 'fees', 'schedules', 'registrationCounts'
                ))->render();
            })(),
            'referrals' => (function () {
                $referrals = Referral::with('owner')->withCount(['registrations', 'sppRates'])->latest()->get();
                $users = User::orderBy('name')->get(['id', 'name', 'email']);
                $fees = Fee::with(['period', 'path', 'program'])->orderBy('period_id')->orderBy('path_id')->get();
                $periods = Period::orderByDesc('tanggal_mulai')->get();
                $paths = PmbPath::orderBy('nama_jalur')->get();
                $programs = StudyProgram::orderBy('nama_prodi')->get(['id', 'nama_prodi']);
                $sppRates = ReferralSppRate::with(['referral.owner', 'fee.period', 'fee.path', 'fee.program'])
                    ->latest()->get();
                return view('admin.pmb.sections.referrals', compact('referrals', 'users', 'fees', 'periods', 'paths', 'programs', 'sppRates'))->render();
            })(),
            'requirements' => (function () {
                $paths = PmbPath::orderBy('nama_jalur')->get();
                $requirements = DocumentRequirement::with('path')->orderBy('path_id')->orderBy('nama_dokumen')->get();
                return view('admin.pmb.sections.requirements', compact('paths', 'requirements'))->render();
            })(),
            default => abort(404),
        };

        return response()->json(['html' => $html]);
    }

    public function storePeriodWizard(Request $request)
    {
        $data = $request->validate([
            'nama_periode' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'is_active' => ['nullable', 'boolean'],
            'schedules' => ['nullable', 'array'],
            'schedules.*.enabled' => ['nullable', 'boolean'],
            'schedules.*.path_id' => ['required_with:schedules', 'integer', 'exists:pmb_paths,id'],
            'schedules.*.tanggal_mulai' => ['nullable', 'date'],
            'schedules.*.tanggal_selesai' => ['nullable', 'date'],
            'fees' => ['nullable', 'array'],
            'fees.*.path_id' => ['required_with:fees', 'integer', 'exists:pmb_paths,id'],
            'fees.*.program_id' => ['required_with:fees', 'integer', 'exists:pmb_study_programs,id'],
            'fees.*.nominal_pendaftaran' => ['nullable', 'numeric', 'min:0'],
            'fees.*.nominal_spp' => ['nullable', 'numeric', 'min:0'],
        ]);

        $openedPathsCount = 0;
        $savedFeesCount = 0;

        DB::transaction(function () use ($data, &$openedPathsCount, &$savedFeesCount) {
            if (! empty($data['is_active'])) {
                Period::query()->update(['is_active' => false]);
            }

            $period = Period::create([
                'nama_periode' => $data['nama_periode'],
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'is_active' => ! empty($data['is_active']),
            ]);

            foreach ($data['schedules'] ?? [] as $sched) {
                if (empty($sched['enabled'])) {
                    continue;
                }
                $start = $sched['tanggal_mulai'] ?: $data['tanggal_mulai'];
                $end = $sched['tanggal_selesai'] ?: $data['tanggal_selesai'];
                if ($end < $start) {
                    $end = $start;
                }
                PeriodPathSchedule::updateOrCreate(
                    ['period_id' => $period->id, 'path_id' => $sched['path_id']],
                    ['tanggal_mulai' => $start, 'tanggal_selesai' => $end, 'is_active' => true]
                );
                $openedPathsCount++;
            }

            foreach ($data['fees'] ?? [] as $feeRow) {
                $hasReg = isset($feeRow['nominal_pendaftaran']) && $feeRow['nominal_pendaftaran'] !== '';
                $hasSpp = isset($feeRow['nominal_spp']) && $feeRow['nominal_spp'] !== '';
                if (! $hasReg && ! $hasSpp) {
                    continue;
                }
                Fee::updateOrCreate(
                    [
                        'period_id' => $period->id,
                        'path_id' => $feeRow['path_id'],
                        'program_id' => $feeRow['program_id'],
                    ],
                    [
                        'nominal_pendaftaran' => $hasReg ? $feeRow['nominal_pendaftaran'] : 0,
                        'nominal_spp' => $hasSpp ? $feeRow['nominal_spp'] : 0,
                    ]
                );
                $savedFeesCount++;
            }
        });

        $msg = "Periode '{$data['nama_periode']}' berhasil dibuat";
        if ($openedPathsCount > 0) {
            $msg .= ", {$openedPathsCount} jalur dibuka";
        }
        if ($savedFeesCount > 0) {
            $msg .= ", {$savedFeesCount} tarif biaya disimpan";
        } else {
            $msg .= " (biaya dapat ditetapkan menyusul)";
        }

        return $this->mutationResponse($request, $msg.'.');
    }

    public function storePeriod(Request $request)
    {
        $data = $request->validate([
            'nama_periode' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($data) {
            if (! empty($data['is_active'])) {
                Period::query()->update(['is_active' => false]);
            }

            Period::create([
                'nama_periode' => $data['nama_periode'],
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'is_active' => ! empty($data['is_active']),
            ]);
        });

        return $this->mutationResponse($request, 'Periode PMB berhasil ditambahkan.');
    }

    public function updatePeriod(Request $request, int $periodId)
    {
        $data = $request->validate([
            'nama_periode' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'is_active' => ['required', 'boolean'],
        ]);
        $period = Period::findOrFail($periodId);

        DB::transaction(function () use ($period, $data) {
            if ($data['is_active']) Period::where('id', '!=', $period->id)->update(['is_active' => false]);
            $period->update($data);
        });

        return $this->mutationResponse($request, 'Periode PMB berhasil diperbarui.');
    }

    public function destroyPeriod(Request $request, int $periodId)
    {
        $period = Period::findOrFail($periodId);
        if ($period->registrations()->exists() || $period->fees()->exists()) {
            return $this->deleteBlocked($request, 'Periode sudah digunakan oleh pendaftar atau pengaturan biaya.');
        }
        $period->delete();

        return $this->mutationResponse($request, 'Periode PMB berhasil dihapus.');
    }

    public function storePath(Request $request)
    {
        $data = $request->validate([
            'nama_jalur' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
        ]);
        PmbPath::create($data);

        return $this->mutationResponse($request, 'Jalur pendaftaran berhasil ditambahkan.');
    }

    public function updatePath(Request $request, int $pathId)
    {
        $data = $request->validate([
            'nama_jalur' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
        ]);
        PmbPath::findOrFail($pathId)->update($data);

        return $this->mutationResponse($request, 'Jalur pendaftaran berhasil diperbarui.');
    }

    public function destroyPath(Request $request, int $pathId)
    {
        $path = PmbPath::findOrFail($pathId);
        if ($path->registrations()->exists() || $path->fees()->exists() || $path->documentRequirements()->exists()) {
            return $this->deleteBlocked($request, 'Jalur sudah dipakai pendaftar, biaya, atau persyaratan dokumen.');
        }
        $path->delete();

        return $this->mutationResponse($request, 'Jalur pendaftaran berhasil dihapus.');
    }

    public function storeDocumentRequirement(Request $request)
    {
        $data = $this->validatedDocumentRequirement($request);
        DocumentRequirement::create($data);
        return $this->mutationResponse($request, 'Persyaratan berkas berhasil ditambahkan.');
    }

    public function updateDocumentRequirement(Request $request, int $requirementId)
    {
        $data = $this->validatedDocumentRequirement($request);
        DocumentRequirement::findOrFail($requirementId)->update($data);
        return $this->mutationResponse($request, 'Persyaratan berkas berhasil diperbarui.');
    }

    public function destroyDocumentRequirement(Request $request, int $requirementId)
    {
        $requirement = DocumentRequirement::findOrFail($requirementId);
        if ($requirement->candidateDocuments()->exists()) {
            return $this->deleteBlocked($request, 'Persyaratan ini sudah memiliki berkas pendaftar sehingga tidak dapat dihapus.');
        }
        $requirement->delete();
        return $this->mutationResponse($request, 'Persyaratan berkas berhasil dihapus.');
    }

    private function validatedDocumentRequirement(Request $request): array
    {
        $data = $request->validate([
            'path_id' => ['required', 'exists:pmb_paths,id'],
            'nama_dokumen' => ['required', 'string', 'max:255'],
            'is_required' => ['nullable', 'boolean'],
            'format_file' => ['required', 'string', 'max:100'],
        ]);
        $allowed = ['pdf', 'jpg', 'jpeg', 'png', 'webp'];
        $formats = collect(explode(',', strtolower($data['format_file'])))
            ->map(fn ($format) => ltrim(trim($format), '.'))
            ->filter(fn ($format) => in_array($format, $allowed, true))->unique()->values();
        if ($formats->isEmpty()) {
            throw \Illuminate\Validation\ValidationException::withMessages(['format_file' => 'Pilih format PDF atau gambar yang didukung (JPG, PNG, WEBP).']);
        }
        return [
            'path_id' => $data['path_id'],
            'nama_dokumen' => $data['nama_dokumen'],
            'is_required' => $request->boolean('is_required'),
            'format_file' => $formats->implode(','),
        ];
    }

    public function uploadCandidateDocument(Request $request, int $registrationId, int $requirementId)
    {
        $actingContext = $this->resolveActingContext($request);
        $registration = Registration::whereKey($registrationId)
            ->where(function ($query) use ($actingContext) {
                if ($actingContext['isActing'] && $actingContext['candidate']) {
                    $query->where('candidate_id', $actingContext['candidate']->id);
                } else {
                    $query->whereHas('candidate', fn ($q) => $q->where('user_id', auth()->id()));
                }
            })->firstOrFail();
        $requirement = DocumentRequirement::whereKey($requirementId)->where('path_id', $registration->path_id)->firstOrFail();
        $allowed = collect(explode(',', strtolower($requirement->format_file)))
            ->map(fn ($format) => ltrim(trim($format), '.'))
            ->filter(fn ($format) => in_array($format, ['pdf', 'jpg', 'jpeg', 'png', 'webp'], true))->values();
        abort_if($allowed->isEmpty(), 422, 'Format unggahan persyaratan belum dikonfigurasi.');
        $data = $request->validate(['file' => ['required', 'file', 'max:10240', 'mimes:'.$allowed->implode(',')]]);
        $path = $data['file']->store('pmb/candidate-documents', 'local');
        $document = CandidateDocument::firstOrNew([
            'registration_id' => $registration->id,
            'requirement_id' => $requirement->id,
        ]);
        $oldPath = $document->file_path;
        $document->fill(['file_path' => $path, 'status_verifikasi' => 'pending', 'catatan_admin' => null])->save();
        if ($oldPath) Storage::disk('local')->delete($oldPath);
        return redirect()->route('pmb.index')->with('success', 'Berkas berhasil diunggah.');
    }

    public function downloadCandidateDocument(int $documentId)
    {
        $document = CandidateDocument::with('registration.candidate')->findOrFail($documentId);
        $user = auth()->user();
        abort_unless(
            $document->registration?->candidate?->user_id === $user->id
                || (int) $document->registration?->referral_by === (int) $user->id
                || $user->can('pmb-manage') || $user->can('pmb-review') || $user->can('pmb-access') || $user->can('pmb-registration-manage'),
            403
        );
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);
        return Storage::disk('local')->download($document->file_path, basename($document->file_path));
    }

    public function previewCandidateDocument(int $documentId)
    {
        $document = CandidateDocument::with('registration.candidate')->findOrFail($documentId);
        $user = auth()->user();
        abort_unless(
            $document->registration?->candidate?->user_id === $user->id
                || (int) $document->registration?->referral_by === (int) $user->id
                || $user->can('pmb-manage') || $user->can('pmb-review') || $user->can('pmb-access') || $user->can('pmb-registration-manage'),
            403
        );
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        $mimeType = Storage::disk('local')->mimeType($document->file_path);
        abort_unless(in_array($mimeType, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true), 415);

        return Storage::disk('local')->response(
            $document->file_path,
            basename($document->file_path),
            ['X-Content-Type-Options' => 'nosniff'],
            'inline'
        );
    }

    public function verifyCandidateDocument(Request $request, int $documentId)
    {
        $data = $request->validate([
            'status_verifikasi' => ['required', Rule::in(['valid', 'invalid'])],
            'catatan_admin' => ['nullable', 'string', 'max:2000'],
        ]);
        CandidateDocument::findOrFail($documentId)->update([
            'status_verifikasi' => $data['status_verifikasi'],
            'catatan_admin' => $data['status_verifikasi'] === 'invalid' ? ($data['catatan_admin'] ?? null) : null,
        ]);
        return $this->mutationResponse($request, 'Status berkas pendaftar berhasil diperbarui.');
    }

    public function updatePeriodStatus(Request $request, int $periodId)
    {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $period = Period::findOrFail($periodId);

        DB::transaction(function () use ($period, $data) {
            if ($data['is_active']) {
                Period::query()->update(['is_active' => false]);
            }

            $period->update(['is_active' => $data['is_active']]);
        });

        return $this->mutationResponse($request, 'Status periode berhasil diperbarui.');
    }

    public function storeProgram(Request $request)
    {
        $data = $request->validate([
            'id_dikti' => ['nullable', 'uuid', 'unique:pmb_study_programs,id_dikti'],
            'kode_prodi' => ['required', 'string', 'max:255', 'unique:pmb_study_programs,kode_prodi'],
            'nama_prodi' => ['required', 'string', 'max:255'],
            'jenjang' => ['required', 'string', 'max:50'],
        ]);

        StudyProgram::create([...$data, 'is_active' => true]);

        return $this->mutationResponse($request, 'Program studi berhasil ditambahkan.');
    }

    public function updateProgram(Request $request, int $programId)
    {
        $data = $request->validate([
            'id_dikti' => ['nullable', 'uuid', Rule::unique('pmb_study_programs', 'id_dikti')->ignore($programId)],
            'kode_prodi' => ['required', 'string', 'max:255', Rule::unique('pmb_study_programs', 'kode_prodi')->ignore($programId)],
            'nama_prodi' => ['required', 'string', 'max:255'],
            'jenjang' => ['required', 'string', 'max:50'],
            'is_active' => ['required', 'boolean'],
        ]);
        StudyProgram::findOrFail($programId)->update($data);

        return $this->mutationResponse($request, 'Program studi berhasil diperbarui.');
    }

    public function destroyProgram(Request $request, int $programId)
    {
        $program = StudyProgram::findOrFail($programId);
        if ($program->fees()->exists() || $program->firstChoiceRegistrations()->exists() || $program->secondChoiceRegistrations()->exists()) {
            return $this->deleteBlocked($request, 'Program studi sudah dipakai oleh biaya atau data pendaftar.');
        }
        $program->delete();

        return $this->mutationResponse($request, 'Program studi berhasil dihapus.');
    }

    public function storeFee(Request $request)
    {
        $data = $request->validate([
            'period_id' => ['required', 'exists:pmb_periods,id'],
            'path_id' => ['required', 'exists:pmb_paths,id'],
            'program_id' => ['required', 'exists:pmb_study_programs,id'],
            'nominal_pendaftaran' => ['required', 'numeric', 'min:0'],
            'nominal_spp' => ['required', 'numeric', 'min:0'],
        ]);

        $fee = Fee::updateOrCreate(
            [
                'period_id' => $data['period_id'],
                'path_id' => $data['path_id'],
                'program_id' => $data['program_id'],
            ],
            [
                'nominal_pendaftaran' => $data['nominal_pendaftaran'],
                'nominal_spp' => $data['nominal_spp'],
            ]
        );
        $this->syncRegistrationsForFee($fee);

        return $this->mutationResponse($request, 'Biaya pendaftaran berhasil disimpan.');
    }

    public function storeReferral(Request $request)
    {
        $data = $request->validate([
            'marketing_name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:255'],
        ]);
        do {
            $code = Str::upper(Str::random(10));
        } while (Referral::where('kode_referral', $code)->exists());

        $token = bin2hex(random_bytes(32));
        $referral = Referral::create([
            'marketing_name' => trim($data['marketing_name']),
            'whatsapp' => preg_replace('/[^0-9+]/', '', $data['whatsapp']),
            'contact_email' => $data['contact_email'] ?? null,
            'claim_token_hash' => hash('sha256', $token),
            'claim_expires_at' => now()->addDays(14),
            'created_by' => $request->user()->id,
            'kode_referral' => $code,
            'is_active' => true,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data marketing dan kode referral berhasil disiapkan.',
                'marketing_name' => $referral->marketing_name,
                'whatsapp' => $referral->whatsapp,
                'claim_url' => route('pmb.marketing-claim.show', ['token' => $token]),
                'referral_code' => $referral->kode_referral,
            ]);
        }

        return back()->with('success', 'Data marketing dan kode referral berhasil disiapkan.');
    }

    public function importReferrals(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'rb');
        abort_unless($handle, 422, 'File import tidak dapat dibaca.');

        $firstLine = fgets($handle);
        rewind($handle);
        $delimiter = substr_count((string) $firstLine, ';') > substr_count((string) $firstLine, ',') ? ';' : ',';
        $headers = fgetcsv($handle, 0, $delimiter);
        $headers = array_map(function ($header) {
            $header = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header);
            return Str::of($header)->lower()->trim()->replace([' ', '-', '.'], '_')->toString();
        }, $headers ?: []);
        $headerMap = array_flip($headers);

        $nameKeys = ['nama_marketing', 'nama', 'name', 'marketing'];
        $phoneKeys = ['whatsapp', 'no_whatsapp', 'nomor_whatsapp', 'phone', 'telepon', 'no_hp'];
        $emailKeys = ['email', 'email_marketing'];
        $getValue = static function (array $row, array $keys) use ($headerMap) {
            foreach ($keys as $key) {
                $index = $headerMap[$key] ?? false;
                if ($index !== false && filled($row[$index] ?? null)) return trim((string) $row[$index]);
            }
            return null;
        };

        $created = 0;
        $skipped = 0;
        $errors = [];

        DB::transaction(function () use ($handle, $delimiter, $getValue, $nameKeys, $phoneKeys, $emailKeys, &$created, &$skipped, &$errors) {
            $line = 1;
            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                $line++;
                if (count(array_filter($row, static fn ($value) => filled(trim((string) $value)))) === 0) continue;

                $name = $getValue($row, $nameKeys);
                $phone = $getValue($row, $phoneKeys);
                $email = $getValue($row, $emailKeys);
                if (blank($name) || blank($phone)) {
                    $errors[] = "Baris {$line}: nama_marketing dan whatsapp wajib diisi.";
                    $skipped++;
                    continue;
                }

                $phone = preg_replace('/[^0-9+]/', '', $phone);
                if (blank($phone)) {
                    $errors[] = "Baris {$line}: nomor WhatsApp tidak valid.";
                    $skipped++;
                    continue;
                }
                if (Referral::where('whatsapp', $phone)->exists()) {
                    $errors[] = "Baris {$line}: nomor WhatsApp sudah terdaftar.";
                    $skipped++;
                    continue;
                }
                if ($email && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = "Baris {$line}: format email tidak valid.";
                    $skipped++;
                    continue;
                }

                do {
                    $code = Str::upper(Str::random(10));
                } while (Referral::where('kode_referral', $code)->exists());
                $token = bin2hex(random_bytes(32));
                Referral::create([
                    'marketing_name' => $name,
                    'whatsapp' => $phone,
                    'contact_email' => $email ?: null,
                    'claim_token_hash' => hash('sha256', $token),
                    'claim_expires_at' => now()->addDays(14),
                    'created_by' => auth()->id(),
                    'kode_referral' => $code,
                    'is_active' => true,
                ]);
                $created++;
            }
        });
        fclose($handle);
        return response()->json([
            'message' => "Import selesai: {$created} marketing ditambahkan, {$skipped} baris dilewati.",
            'created' => $created,
            'skipped' => $skipped,
            'errors' => array_slice($errors, 0, 20),
        ]);
    }

    public function downloadReferralImportTemplate()
    {
        return response()->streamDownload(function () {
            echo "nama_marketing,whatsapp,email\n";
            echo "Contoh Marketing,081234567890,marketing@example.com\n";
        }, 'template-import-marketing.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function saveReferralSppRate(Request $request)
    {
        $data = $request->validate([
            'referral_id' => ['required', 'exists:pmb_referrals,id'],
            'fee_id' => ['required', 'exists:pmb_fees,id'],
            'nominal_spp' => ['required', 'numeric', 'min:0'],
        ]);

        ReferralSppRate::updateOrCreate(
            ['referral_id' => $data['referral_id'], 'fee_id' => $data['fee_id']],
            ['nominal_spp' => $data['nominal_spp']]
        );

        return $this->mutationResponse($request, 'Harga SPP khusus marketing berhasil disimpan.');
    }

    public function getMarketingSppRates(Request $request)
    {
        $request->merge([
            'periode_id' => $request->input('periode_id', $request->input('periode_sumber')),
            'jalur_id' => $request->input('jalur_id', $request->input('jalur_sumber')),
        ]);
        $data = $request->validate([
            'marketing_id' => ['required', 'integer', 'exists:pmb_referrals,id'],
            'periode_id' => ['required', 'integer', 'exists:pmb_periods,id'],
            'jalur_id' => ['required', 'integer', 'exists:pmb_paths,id'],
        ]);

        $items = ReferralSppRate::query()
            ->where('referral_id', $data['marketing_id'])
            ->whereHas('fee', fn ($query) => $query
                ->where('period_id', $data['periode_id'])
                ->where('path_id', $data['jalur_id']))
            ->with('fee:id,program_id')
            ->get()
            ->map(fn (ReferralSppRate $rate) => [
                'program_id' => (string) $rate->fee->program_id,
                'nominal_spp' => (string) $rate->nominal_spp,
            ])
            ->values();

        return response()->json(['items' => $items]);
    }

    public function renewReferralClaimLink(Request $request, int $referralId)
    {
        $referral = Referral::findOrFail($referralId);
        abort_if($referral->owner_id || $referral->claimed_at, 422, 'Marketing ini sudah mengklaim akunnya.');

        $token = bin2hex(random_bytes(32));
        $referral->update([
            'claim_token_hash' => hash('sha256', $token),
            'claim_expires_at' => now()->addDays(14),
        ]);

        return response()->json([
            'message' => 'Link klaim baru berhasil dibuat dan berlaku 14 hari.',
            'marketing_name' => $referral->marketing_name,
            'whatsapp' => $referral->whatsapp,
            'claim_url' => route('pmb.marketing-claim.show', ['token' => $token]),
            'referral_code' => $referral->kode_referral,
        ]);
    }

    public function updateReferralWhatsapp(Request $request, int $referralId)
    {
        $data = $request->validate([
            'whatsapp' => ['required', 'string', 'max:30'],
        ]);
        $whatsapp = preg_replace('/[^0-9+]/', '', $data['whatsapp']);
        if (blank($whatsapp)) {
            throw ValidationException::withMessages(['whatsapp' => 'Nomor WhatsApp harus berisi angka.']);
        }

        DB::transaction(function () use ($referralId, $whatsapp) {
            $referral = Referral::with('owner')->lockForUpdate()->findOrFail($referralId);
            $referral->update(['whatsapp' => $whatsapp]);
            if ($referral->owner) {
                $referral->owner->update(['phone' => $whatsapp]);
            }
        });

        return $this->mutationResponse($request, 'Nomor WhatsApp marketing berhasil diperbarui.');
    }

    public function linkReferralEmail(Request $request, int $referralId)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);
        $email = mb_strtolower(trim($data['email']));

        $linkedUser = DB::transaction(function () use ($referralId, $email) {
            $referral = Referral::lockForUpdate()->findOrFail($referralId);
            abort_if($referral->owner_id || $referral->claimed_at, 422, 'Marketing ini sudah memiliki akun tertaut.');

            $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();
            if (! $user) {
                throw ValidationException::withMessages([
                    'email' => 'Akun dengan email tersebut belum terdaftar.',
                ]);
            }

            $user->givePermissionTo('pmb-marketing');
            $referral->update([
                'owner_id' => $user->id,
                'contact_email' => $user->email,
                'claimed_at' => now(),
            ]);

            return $user;
        });

        return $this->mutationResponse($request, "Marketing berhasil ditautkan ke {$linkedUser->email} dan akses marketing telah diberikan.");
    }

    public function updateReferralSppRate(Request $request, int $rateId)
    {
        $data = $request->validate([
            'nominal_spp' => ['required', 'numeric', 'min:0'],
        ]);
        ReferralSppRate::findOrFail($rateId)->update($data);

        return $this->mutationResponse($request, 'Harga SPP khusus berhasil diperbarui.');
    }

    public function saveReferralSppRatesBulk(Request $request)
    {
        $data = $request->validate([
            'referral_id' => ['required', 'exists:pmb_referrals,id'],
            'period_id' => ['required', 'exists:pmb_periods,id'],
            'path_id' => ['required', 'exists:pmb_paths,id'],
            'nominal_spp' => ['nullable', 'numeric', 'min:0', 'required_without:items'],
            'items' => ['nullable', 'array', 'min:1'],
            'items.*.program_id' => ['required_with:items', 'integer', 'distinct', 'exists:pmb_study_programs,id'],
            'items.*.nominal_spp' => ['required_with:items', 'numeric', 'min:0'],
        ]);
        $fees = Fee::where('period_id', $data['period_id'])->where('path_id', $data['path_id'])
            ->when(! empty($data['items']), fn ($query) => $query->whereIn('program_id', collect($data['items'])->pluck('program_id')))
            ->get();
        if (! empty($data['items'])) {
            $requestedPrograms = collect($data['items'])->pluck('program_id')->map(fn ($id) => (int) $id);
            $missingPrograms = $requestedPrograms->diff($fees->pluck('program_id')->map(fn ($id) => (int) $id));
            if ($missingPrograms->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'items' => 'Sebagian program studi belum memiliki konfigurasi biaya untuk periode dan jalur tersebut.',
                ]);
            }
        }
        if ($fees->isEmpty()) {
            throw ValidationException::withMessages([
                'period_id' => 'Belum ada konfigurasi biaya untuk periode dan jalur tersebut. Atur biaya PMB terlebih dahulu.',
            ]);
        }

        DB::transaction(function () use ($data, $fees) {
            $prices = collect($data['items'] ?? [])->keyBy('program_id');
            foreach ($fees as $fee) {
                ReferralSppRate::updateOrCreate(
                    ['referral_id' => $data['referral_id'], 'fee_id' => $fee->id],
                    ['nominal_spp' => $prices->get($fee->program_id)['nominal_spp'] ?? $data['nominal_spp']]
                );
            }
        });

        return $this->mutationResponse($request, "Harga SPP berhasil disimpan untuk {$fees->count()} program studi.");
    }

    public function destroyReferralSppRate(Request $request, int $rateId)
    {
        ReferralSppRate::findOrFail($rateId)->delete();

        return $this->mutationResponse($request, 'Harga khusus dihapus. Pendaftar berikutnya kembali memakai harga SPP standar.');
    }

    public function updateReferralStatus(Request $request, int $referralId)
    {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        Referral::findOrFail($referralId)->update($data);

        return $this->mutationResponse($request, 'Status referral berhasil diperbarui.');
    }

    public function destroyReferral(Request $request, int $referralId)
    {
        Referral::findOrFail($referralId)->delete();

        return $this->mutationResponse($request, 'Kode referral berhasil dihapus.');
    }

    public function storeFeesBulk(Request $request)
    {
        $data = $request->validate([
            'period_id' => ['required', 'exists:pmb_periods,id'],
            'path_id' => ['required', 'exists:pmb_paths,id'],
            'fees' => ['required', 'array', 'min:1'],
            'fees.*.program_id' => ['required', 'integer', 'distinct', 'exists:pmb_study_programs,id'],
            'fees.*.nominal_pendaftaran' => ['required', 'numeric', 'min:0'],
            'fees.*.nominal_spp' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($data) {
            foreach ($data['fees'] as $feeData) {
                $fee = Fee::updateOrCreate(
                    [
                        'period_id' => $data['period_id'],
                        'path_id' => $data['path_id'],
                        'program_id' => $feeData['program_id'],
                    ],
                    [
                        'nominal_pendaftaran' => $feeData['nominal_pendaftaran'],
                        'nominal_spp' => $feeData['nominal_spp'],
                    ]
                );
                $this->syncRegistrationsForFee($fee);
            }
        });

        return $this->mutationResponse($request, 'Biaya berhasil disimpan untuk seluruh program studi.');
    }

    public function savePeriodPathSchedule(Request $request)
    {
        $data = $request->validate([
            'period_id' => ['required', 'exists:pmb_periods,id'],
            'path_id' => ['required', 'exists:pmb_paths,id'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'is_active' => ['required', 'boolean'],
        ]);

        PeriodPathSchedule::updateOrCreate(
            ['period_id' => $data['period_id'], 'path_id' => $data['path_id']],
            ['tanggal_mulai' => $data['tanggal_mulai'], 'tanggal_selesai' => $data['tanggal_selesai'], 'is_active' => $data['is_active']]
        );

        return $this->mutationResponse($request, 'Jadwal pendaftaran jalur berhasil disimpan.');
    }

    public function updatePeriodPathSchedule(Request $request, int $scheduleId)
    {
        $data = $request->validate([
            'period_id' => ['required', 'exists:pmb_periods,id'],
            'path_id' => ['required', 'exists:pmb_paths,id'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'is_active' => ['required', 'boolean'],
        ]);

        $schedule = PeriodPathSchedule::findOrFail($scheduleId);

        $duplicate = PeriodPathSchedule::where('period_id', $data['period_id'])
            ->where('path_id', $data['path_id'])
            ->where('id', '!=', $scheduleId)
            ->exists();

        if ($duplicate) {
            return response()->json(['message' => 'Jadwal untuk kombinasi periode dan jalur tersebut sudah ada.'], 422);
        }

        $schedule->update($data);

        return $this->mutationResponse($request, 'Jadwal pendaftaran jalur berhasil diperbarui.');
    }

    public function destroyPeriodPathSchedule(Request $request, int $scheduleId)
    {
        PeriodPathSchedule::findOrFail($scheduleId)->delete();

        return $this->mutationResponse($request, 'Jadwal pendaftaran jalur berhasil dihapus.');
    }

    public function updateFee(Request $request, int $feeId)
    {
        $data = $request->validate([
            'period_id' => ['required', 'exists:pmb_periods,id'],
            'path_id' => ['required', 'exists:pmb_paths,id'],
            'program_id' => ['required', 'exists:pmb_study_programs,id'],
            'nominal_pendaftaran' => ['required', 'numeric', 'min:0'],
            'nominal_spp' => ['required', 'numeric', 'min:0'],
        ]);
        $duplicate = Fee::where('period_id', $data['period_id'])
            ->where('path_id', $data['path_id'])
            ->where('program_id', $data['program_id'])
            ->where('id', '!=', $feeId)
            ->exists();
        if ($duplicate) {
            return response()->json(['message' => 'Biaya untuk periode, jalur, dan program studi ini sudah ada.'], 422);
        }
        $fee = Fee::findOrFail($feeId);
        $fee->update($data);
        $this->syncRegistrationsForFee($fee);

        return $this->mutationResponse($request, 'Pengaturan biaya berhasil diperbarui.');
    }

    private function syncRegistrationsForFee(Fee $fee): void
    {
        $registrations = Registration::with(['payments.installments'])
            ->where('period_id', $fee->period_id)
            ->where('path_id', $fee->path_id)
            ->where('prodi_id_1', $fee->program_id)
            ->get();

        if ($registrations->isEmpty()) {
            return;
        }

        $referralRates = ReferralSppRate::where('fee_id', $fee->id)
            ->pluck('nominal_spp', 'referral_id');

        foreach ($registrations as $registration) {
            $targetSpp = $registration->referral_id
                ? ($referralRates->get($registration->referral_id) ?? $fee->nominal_spp)
                : $fee->nominal_spp;

            if ((string) $registration->nominal_spp !== (string) $targetSpp) {
                $registration->update(['nominal_spp' => $targetSpp]);
            }

            $payment = $registration->payments->firstWhere('jenis_tagihan', 'pendaftaran');
            if (! $payment) {
                $registration->payments()->create([
                    'jenis_tagihan' => 'pendaftaran',
                    'nominal_tagihan' => $fee->nominal_pendaftaran,
                    'status' => (float) $fee->nominal_pendaftaran === 0.0 ? 'lunas' : 'pending',
                ]);
                continue;
            }

            if ($payment->status === 'lunas') {
                continue;
            }

            $payment->update(['nominal_tagihan' => $fee->nominal_pendaftaran]);
            if ($payment->installments->isNotEmpty()) {
                $payment->syncFromInstallments();
            } elseif ((float) $fee->nominal_pendaftaran === 0.0) {
                $payment->update(['status' => 'lunas']);
            }
        }
    }

    public function destroyFee(Request $request, int $feeId)
    {
        Fee::findOrFail($feeId)->delete();

        return $this->mutationResponse($request, 'Pengaturan biaya berhasil dihapus.');
    }

    public function updateRegistrationStatus(Request $request, int $registrationId)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['draft', 'berkas_masuk', 'review', 'sudah_ujian', 'lulus', 'diterima', 'ditolak', 'mundur'])],
        ]);

        $registration = Registration::with('payments')->findOrFail($registrationId);
        if ($data['status'] === 'diterima' && $registration->payments->contains(fn (Payment $payment) => $payment->status !== 'lunas')) {
            $msg = 'Pendaftar belum dapat ditetapkan sebagai Diterima karena masih ada tagihan pembayaran yang belum lunas.';
            return $request->expectsJson()
                ? response()->json(['message' => $msg], 422)
                : back()->withErrors(['status' => $msg]);
        }

        $registration->update(['status' => $data['status']]);

        return $this->mutationResponse($request, 'Status pendaftaran berhasil diperbarui.');
    }

    public function updateCandidateDesil(Request $request, int $registrationId)
    {
        $data = $request->validate([
            'desil' => ['nullable', 'integer', 'between:1,10'],
        ]);

        $registration = Registration::with('candidate')->findOrFail($registrationId);
        $registration->candidate->update(['desil' => $data['desil'] ?? null]);

        return $this->mutationResponse($request, 'Desil calon mahasiswa berhasil diperbarui.');
    }

    public function updateRegistrationDetails(Request $request, int $registrationId)
    {
        $data = $request->validate([
            'nama_mahasiswa' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'digits:16'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'handphone' => ['nullable', 'string', 'max:20'],
            'desil' => ['nullable', 'integer', 'between:1,10'],
            'referral_id' => ['nullable', 'exists:pmb_referrals,id'],
            'status' => ['required', Rule::in(['draft', 'berkas_masuk', 'review', 'sudah_ujian', 'lulus', 'diterima', 'ditolak', 'mundur'])],
        ]);

        $registration = Registration::with(['candidate', 'payments'])->findOrFail($registrationId);
        if ($data['status'] === 'diterima' && $registration->payments->contains(fn (Payment $payment) => $payment->status !== 'lunas')) {
            throw ValidationException::withMessages([
                'status' => 'Pendaftar belum dapat ditetapkan sebagai Diterima karena masih ada tagihan pembayaran yang belum lunas.',
            ]);
        }
        $referral = ! empty($data['referral_id']) ? Referral::find($data['referral_id']) : null;

        DB::transaction(function () use ($registration, $data, $referral) {
            $registration->candidate->update([
                'nama_mahasiswa' => $data['nama_mahasiswa'],
                'nik' => $data['nik'] ?? null,
                'jenis_kelamin' => $data['jenis_kelamin'] ?? null,
                'handphone' => $data['handphone'] ?? null,
                'desil' => $data['desil'] ?? null,
            ]);
            $registration->update([
                'status' => $data['status'],
                'referral_id' => $referral?->id,
                'referral_by' => $referral?->owner_id,
            ]);
        });

        return $this->mutationResponse($request, 'Data pendaftar berhasil diperbarui.');
    }

    public function assignRegistrationReferral(Request $request, int $registrationId)
    {
        $data = $request->validate([
            'referral_id' => ['nullable', 'exists:pmb_referrals,id'],
            'apply_marketing_spp' => ['nullable', 'boolean'],
        ]);

        $registration = Registration::findOrFail($registrationId);
        $referral = ! empty($data['referral_id']) ? Referral::with('owner')->find($data['referral_id']) : null;

        $this->applyReferralToRegistration($registration, $referral, $request->boolean('apply_marketing_spp'));

        $targetLabel = $referral
            ? ($referral->owner?->name ?? $referral->marketing_name).' ('.$referral->kode_referral.')'
            : 'Tanpa Referral / Mandiri';

        return $this->mutationResponse($request, "Pendaftar berhasil dipindahkan ke marketing: {$targetLabel}.");
    }

    public function bulkAssignRegistrationReferral(Request $request)
    {
        $data = $request->validate([
            'registration_ids' => ['required', 'array', 'min:1'],
            'registration_ids.*' => ['integer', 'exists:pmb_registrations,id'],
            'referral_id' => ['nullable', 'exists:pmb_referrals,id'],
            'apply_marketing_spp' => ['nullable', 'boolean'],
        ]);

        $referral = ! empty($data['referral_id']) ? Referral::with('owner')->find($data['referral_id']) : null;
        $applySpp = $request->boolean('apply_marketing_spp');
        $registrations = Registration::whereIn('id', $data['registration_ids'])->get();

        DB::transaction(function () use ($registrations, $referral, $applySpp) {
            foreach ($registrations as $registration) {
                $this->applyReferralToRegistration($registration, $referral, $applySpp);
            }
        });

        $targetLabel = $referral
            ? ($referral->owner?->name ?? $referral->marketing_name).' ('.$referral->kode_referral.')'
            : 'Tanpa Referral / Mandiri';

        return $this->mutationResponse($request, "{$registrations->count()} pendaftar berhasil di-plotting ke: {$targetLabel}.");
    }

    public function assignCandidateReferral(Request $request, int $candidateId)
    {
        $data = $request->validate([
            'referral_id' => ['nullable', 'exists:pmb_referrals,id'],
            'apply_marketing_spp' => ['nullable', 'boolean'],
        ]);

        $candidate = Candidate::with('registrations')->findOrFail($candidateId);
        $referral = ! empty($data['referral_id']) ? Referral::with('owner')->find($data['referral_id']) : null;
        $applySpp = $request->boolean('apply_marketing_spp');

        DB::transaction(function () use ($candidate, $referral, $applySpp) {
            $candidate->update([
                'referral_id' => $referral?->id,
                'referral_by' => $referral?->owner_id,
            ]);

            foreach ($candidate->registrations as $registration) {
                $this->applyReferralToRegistration($registration, $referral, $applySpp);
            }
        });

        $targetLabel = $referral
            ? ($referral->owner?->name ?? $referral->marketing_name).' ('.$referral->kode_referral.')'
            : 'Tanpa Referral / Mandiri';

        return $this->mutationResponse($request, "User {$candidate->nama_mahasiswa} berhasil di-plotting ke: {$targetLabel}.");
    }

    private function applyReferralToRegistration(Registration $registration, ?Referral $referral, bool $applyMarketingSpp): void
    {
        $updatePayload = [
            'referral_id' => $referral?->id,
            'referral_by' => $referral?->owner_id,
        ];

        if ($applyMarketingSpp && $referral) {
            $fee = Fee::where('period_id', $registration->period_id)
                ->where('path_id', $registration->path_id)
                ->where('program_id', $registration->prodi_id_1)
                ->first();
            if ($fee) {
                $customSpp = ReferralSppRate::where('referral_id', $referral->id)
                    ->where('fee_id', $fee->id)
                    ->value('nominal_spp');
                if ($customSpp !== null) {
                    $updatePayload['nominal_spp'] = $customSpp;
                }
            }
        }

        $registration->update($updatePayload);
    }

    public function destroyRegistration(Request $request, int $registrationId)
    {
        $registration = Registration::with('payments')->findOrFail($registrationId);
        $files = $registration->payments->pluck('file_bukti_bayar')->filter()->all();
        $files = array_merge($files, CandidateDocument::where('registration_id', $registrationId)->pluck('file_path')->all());

        DB::transaction(fn () => $registration->delete());
        Storage::disk('local')->delete($files);

        return $this->mutationResponse($request, 'Data pendaftar dan berkas terkait berhasil dihapus.');
    }

    public function destroyCandidate(Request $request, int $candidateId)
    {
        $candidate = Candidate::with(['registrations.payments', 'claim'])->findOrFail($candidateId);
        $registrationIds = $candidate->registrations->pluck('id')->all();

        $files = $candidate->registrations
            ->flatMap(fn ($reg) => $reg->payments->pluck('file_bukti_bayar'))
            ->filter()
            ->all();

        if (! empty($registrationIds)) {
            $files = array_merge(
                $files,
                CandidateDocument::whereIn('registration_id', $registrationIds)->pluck('file_path')->filter()->all()
            );
        }

        if ($candidate->file_ktp_path) {
            $files[] = $candidate->file_ktp_path;
        }

        DB::transaction(function () use ($candidate, $registrationIds) {
            if (! empty($registrationIds)) {
                CandidateDocument::whereIn('registration_id', $registrationIds)->delete();
                Payment::whereIn('registration_id', $registrationIds)->delete();
                Registration::whereIn('id', $registrationIds)->delete();
            }
            $candidate->claim()?->delete();
            $candidate->delete();
        });

        if (! empty($files)) {
            Storage::disk('local')->delete($files);
        }

        return $this->mutationResponse($request, 'Data diri calon mahasiswa beserta pendaftaran terkait berhasil dihapus.');
    }

    public function verifyPayment(Request $request, int $paymentId)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['lunas', 'ditolak'])],
        ]);

        $updated = Payment::whereKey($paymentId)
            ->where('status', 'menunggu_verifikasi')
            ->update([
                'status' => $data['status'],
                'verified_by' => auth()->id(),
            ]);

        if (! $updated) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Tagihan tidak ditemukan atau sudah diproses.',
                ], 422);
            }

            return back()->withErrors(['payment' => 'Tagihan tidak ditemukan atau sudah diproses.']);
        }

        return $this->mutationResponse($request, 'Verifikasi pembayaran berhasil disimpan.');
    }

    private function mutationResponse(Request $request, string $message)
    {
        return $request->expectsJson()
            ? response()->json(['message' => $message])
            : back()->with('success', $message);
    }

    private function deleteBlocked(Request $request, string $message)
    {
        return $request->expectsJson()
            ? response()->json(['message' => $message], 422)
            : back()->withErrors(['delete' => $message]);
    }

    public function downloadPaymentProof(int $paymentId)
    {
        $payment = Payment::with('registration.candidate')->findOrFail($paymentId);
        abort_unless($payment->file_bukti_bayar, 404);

        $candidateUserId = $payment->registration->candidate->user_id;
        abort_unless(
            (int) $candidateUserId === (int) auth()->id()
                || (int) $payment->registration->referral_by === (int) auth()->id()
                || auth()->user()->can('pmb-access')
                || auth()->user()->can('pmb-payment-review')
                || auth()->user()->can('pmb-review')
                || auth()->user()->can('pmb-manage')
                || auth()->user()->can('pmb-registration-manage'),
            403
        );
        abort_unless(Storage::disk('local')->exists($payment->file_bukti_bayar), 404);

        return Storage::disk('local')->download($payment->file_bukti_bayar);
    }

    public function verifyInstallment(Request $request, int $installmentId)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['lunas', 'ditolak'])],
        ]);

        $processed = DB::transaction(function () use ($installmentId, $data) {
            $installment = PaymentInstallment::with('payment')->lockForUpdate()->findOrFail($installmentId);
            if ($installment->status !== 'menunggu_verifikasi') {
                return false;
            }

            $installment->update([
                'status' => $data['status'],
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            $installment->payment->syncFromInstallments();

            return true;
        });

        if (! $processed) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Pembayaran cicilan tidak ditemukan atau sudah diproses.',
                ], 422);
            }

            return back()->withErrors(['payment' => 'Pembayaran cicilan tidak ditemukan atau sudah diproses.']);
        }

        return $this->mutationResponse($request, 'Verifikasi pembayaran cicilan berhasil disimpan.');
    }

    public function showInstallmentReceipt(int $installmentId)
    {
        $installment = PaymentInstallment::with([
            'payment.registration.candidate',
            'payment.registration.period',
            'payment.registration.path',
            'payment.registration.program1',
            'payment.installments',
            'createdBy',
            'verifiedBy',
        ])->findOrFail($installmentId);

        $registration = $installment->payment->registration;
        $candidateUserId = $registration->candidate->user_id;
        abort_unless(
            (int) $candidateUserId === (int) auth()->id()
                || (int) $registration->referral_by === (int) auth()->id()
                || auth()->user()->can('pmb-access')
                || auth()->user()->can('pmb-payment-review')
                || auth()->user()->can('pmb-review')
                || auth()->user()->can('pmb-manage')
                || auth()->user()->can('pmb-registration-manage'),
            403
        );

        return view('pmb.receipt', [
            'installment' => $installment,
            'payment' => $installment->payment,
            'registration' => $registration,
        ]);
    }

    public function downloadInstallmentProof(int $installmentId)
    {
        $installment = PaymentInstallment::with('payment.registration.candidate')->findOrFail($installmentId);
        abort_unless($installment->file_bukti_bayar, 404);

        $registration = $installment->payment->registration;
        $candidateUserId = $registration->candidate->user_id;
        abort_unless(
            (int) $candidateUserId === (int) auth()->id()
                || (int) $registration->referral_by === (int) auth()->id()
                || auth()->user()->can('pmb-access')
                || auth()->user()->can('pmb-payment-review')
                || auth()->user()->can('pmb-review')
                || auth()->user()->can('pmb-manage')
                || auth()->user()->can('pmb-registration-manage'),
            403
        );
        abort_unless(Storage::disk('local')->exists($installment->file_bukti_bayar), 404);

        return Storage::disk('local')->download($installment->file_bukti_bayar);
    }

    public function storeSlider(Request $request)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'link_url' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'image.required' => 'Gambar slider wajib diunggah.',
            'image.image' => 'File slider harus berupa gambar.',
            'image.max' => 'Ukuran gambar slider maksimal 5 MB.',
        ]);

        $imagePath = $data['image']->store('pmb/sliders', 'public');

        LandingSlider::create([
            'title' => $data['title'] ?? null,
            'subtitle' => $data['subtitle'] ?? null,
            'link_url' => $data['link_url'] ?? null,
            'image_path' => $imagePath,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return $this->mutationResponse($request, 'Slider beranda berhasil ditambahkan.');
    }

    public function updateSlider(Request $request, int $sliderId)
    {
        $slider = LandingSlider::findOrFail($sliderId);
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'link_url' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'image.image' => 'File slider harus berupa gambar.',
            'image.max' => 'Ukuran gambar slider maksimal 5 MB.',
        ]);

        $updateData = [
            'title' => $data['title'] ?? null,
            'subtitle' => $data['subtitle'] ?? null,
            'link_url' => $data['link_url'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
        ];

        if ($request->hasFile('image')) {
            $newPath = $data['image']->store('pmb/sliders', 'public');
            $oldPath = $slider->image_path;
            $updateData['image_path'] = $newPath;
            if ($oldPath) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $slider->update($updateData);

        return $this->mutationResponse($request, 'Slider beranda berhasil diperbarui.');
    }

    public function updateSliderStatus(Request $request, int $sliderId)
    {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        LandingSlider::findOrFail($sliderId)->update($data);

        return $this->mutationResponse($request, 'Status slider beranda berhasil diperbarui.');
    }

    public function destroySlider(Request $request, int $sliderId)
    {
        $slider = LandingSlider::findOrFail($sliderId);
        $oldPath = $slider->image_path;
        $slider->delete();
        if ($oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return $this->mutationResponse($request, 'Slider beranda berhasil dihapus.');
    }
}
