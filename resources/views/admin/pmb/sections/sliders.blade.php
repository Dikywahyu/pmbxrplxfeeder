<div class="alert alert-info border-0 shadow-sm mb-3">
    <i class="ti ti-photo me-1"></i> Kelola gambar carousel slider yang tampil di bagian atas halaman awal PMB. Disarankan menggunakan gambar rasio lebar (misalnya 16:6 atau 1920×680 px).
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-primary-subtle border-0">
        <h5 class="card-title mb-1">Tambah Slider Beranda</h5>
        <small class="text-muted">Unggah gambar banner (JPG, PNG, WEBP, maks. 5 MB). Judul, subjudul, dan tautan bersifat opsional.</small>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.pmb.sliders.store') }}" method="POST" enctype="multipart/form-data" data-ajax-form class="row g-3 align-items-end">
            @csrf
            <div class="col-12 col-md-4">
                <label class="form-label" for="slider-image">Gambar Slider <span class="text-danger">*</span></label>
                <input class="form-control" id="slider-image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/*" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label" for="slider-title">Judul Overlay (opsional)</label>
                <input class="form-control" id="slider-title" name="title" type="text" maxlength="255" placeholder="Kosongkan jika teks sudah ada di gambar">
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label" for="slider-subtitle">Subjudul Overlay (opsional)</label>
                <input class="form-control" id="slider-subtitle" name="subtitle" type="text" maxlength="255" placeholder="Deskripsi singkat slide">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="slider-link">Tautan Klik (opsional)</label>
                <input class="form-control" id="slider-link" name="link_url" type="url" maxlength="500" placeholder="https://...">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label" for="slider-order">Urutan Tampil</label>
                <input class="form-control" id="slider-order" name="sort_order" type="number" min="0" value="0">
            </div>
            <div class="col-12 col-md-3 d-grid">
                <button class="btn btn-primary" type="submit"><i class="ti ti-upload me-1"></i>Simpan Slider</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0">
        <h5 class="card-title mb-1">Daftar Slider Beranda</h5>
        <small class="text-muted">Atur urutan, aktif/nonaktif, atau ganti gambar slider.</small>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle pmb-data-table w-100">
                <thead class="table-light">
                    <tr>
                        <th data-orderable="false" data-searchable="false">Pratinjau</th>
                        <th>Info Slide</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th data-orderable="false" data-searchable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sliders as $slider)
                        <tr>
                            <td style="width: 190px;">
                                <a href="{{ $slider->imageUrl() }}" target="_blank" rel="noopener">
                                    <img src="{{ $slider->imageUrl() }}" alt="{{ $slider->title ?: 'Slider PMB' }}" class="rounded border shadow-xs" style="width: 170px; height: 64px; object-fit: cover;">
                                </a>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $slider->title ?: 'Banner Gambar (Tanpa Teks Overlay)' }}</div>
                                @if($slider->subtitle)
                                    <small class="text-muted d-block">{{ $slider->subtitle }}</small>
                                @endif
                                @if($slider->link_url)
                                    <a href="{{ $slider->link_url }}" target="_blank" rel="noopener" class="small text-primary">{{ $slider->link_url }}</a>
                                @endif
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $slider->sort_order }}</span></td>
                            <td>
                                <span class="badge {{ $slider->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                    {{ $slider->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-primary mb-1" data-pmb-edit data-edit-schema="sliders" data-update-url="{{ route('admin.pmb.sliders.update', $slider->id) }}" data-payload="{{ json_encode(['record' => ['title' => $slider->title, 'subtitle' => $slider->subtitle, 'link_url' => $slider->link_url, 'sort_order' => $slider->sort_order]]) }}">
                                    <i class="ti ti-edit me-1"></i>Ubah
                                </button>
                                <form action="{{ route('admin.pmb.sliders.status', $slider->id) }}" method="POST" data-ajax-form class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="is_active" value="{{ $slider->is_active ? 0 : 1 }}">
                                    <button class="btn btn-sm btn-outline-secondary mb-1" type="submit">{{ $slider->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                                <button type="button" class="btn btn-sm btn-outline-danger mb-1" data-pmb-delete data-delete-url="{{ route('admin.pmb.sliders.destroy', $slider->id) }}">Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($sliders->isEmpty())
            <div class="text-center text-muted py-3">Belum ada slider beranda. Unggah gambar untuk menampilkan carousel di halaman awal.</div>
        @endif
    </div>
</div>
