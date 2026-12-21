{{--
    Halaman Form Mulai Rental Baru.
    Mengakomodasi data rental PlayStation/Playbox, durasi bermain, serta estimasi biaya secara live (real-time).
--}}
@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Mulai Rental {{ isset($type) && $type === 'playbox' ? 'Playbox' : 'PlayStation' }}</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('rental.index') }}">Transaksi Rental</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Mulai Rental {{ isset($type) && $type === 'playbox' ? 'Playbox' : 'PlayStation' }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="pd-20 card-box mb-30">
        <div class="clearfix mb-20">
            <div class="pull-left">
                <h4 class="text-blue h4">Form Rental {{ isset($type) && $type === 'playbox' ? 'Playbox' : 'PlayStation' }} Baru</h4>
                <p>Silakan isi data pelanggan dan PlayStation yang dipilih</p>
            </div>
        </div>
        
        <form action="{{ route('rental.store') }}" method="POST">
            @csrf

            <!-- Hidden input to submit customer_name & tv_id -->
            <input type="hidden" name="customer_name" id="customer_name_hidden" value="{{ old('customer_name') }}">
            <input type="hidden" name="tv_id" id="tv_id_hidden" value="{{ old('tv_id') }}">

            <!-- Customer Name Input (for Playbox) -->
            <div class="form-group row" id="customer_name_input_container" style="{{ isset($type) && $type === 'playbox' ? '' : 'display: none;' }}">
                <label class="col-sm-12 col-md-2 col-form-label">Nama Pelanggan</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" type="text" placeholder="Masukkan nama pelanggan" id="customer_name_text" value="{{ old('customer_name') }}">
                </div>
            </div>

            <!-- TV Number Select Dropdown (for PlayStation) -->
            <div class="form-group row" id="customer_name_select_container" style="{{ isset($type) && $type === 'playbox' ? 'display: none;' : '' }}">
                <label class="col-sm-12 col-md-2 col-form-label">Nomor TV</label>
                <div class="col-sm-12 col-md-10">
                    <select class="custom-select col-12" id="customer_name_select">
                        <option value="">-- Pilih Nomor TV --</option>
                        @foreach($tvs as $tv)
                            @if($tv->status === 'Tersedia')
                                <option value="{{ $tv->nomor_tv }}" data-tv-id="{{ $tv->id }}" {{ old('customer_name') == $tv->nomor_tv ? 'selected' : '' }}>
                                    {{ $tv->nomor_tv }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Customer Contact Details -->
            <div id="customer_details_container" style="{{ isset($type) && $type === 'playbox' ? '' : 'display: none;' }}">
                <div class="form-group row">
                    <label class="col-sm-12 col-md-2 col-form-label">Nomor HP / Telepon <span id="no_hp_required_marker" class="text-danger" style="display:none;">*</span></label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" type="text" placeholder="Masukkan nomor telepon/HP..." name="no_hp" id="no_hp" value="{{ old('no_hp') }}">
                        <small class="form-text text-muted" id="no_hp_help">Opsional (Wajib diisi jika menyewa unit tipe PLAYBOX untuk dibawa pulang)</small>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-12 col-md-2 col-form-label">Alamat Lengkap <span id="alamat_required_marker" class="text-danger" style="display:none;">*</span></label>
                    <div class="col-sm-12 col-md-10">
                        <textarea class="form-control" placeholder="Masukkan alamat lengkap pelanggan..." name="alamat" id="alamat" rows="3">{{ old('alamat') }}</textarea>
                        <small class="form-text text-muted" id="alamat_help">Opsional (Wajib diisi jika menyewa unit tipe PLAYBOX untuk dibawa pulang)</small>
                    </div>
                </div>
            </div>

            <!-- Select PlayStation / Playbox -->
            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">{{ isset($type) && $type === 'playbox' ? 'Playbox' : 'PlayStation' }}</label>
                <div class="col-sm-12 col-md-10">
                    <select class="custom-select col-12" name="playstation_id" id="playstation_id" required>
                        <option value="" selected>-- Pilih {{ isset($type) && $type === 'playbox' ? 'Playbox' : 'PlayStation' }} Tersedia --</option>
                        @foreach($playstations as $ps)
                            <option value="{{ $ps->id }}" data-tarif="{{ $ps->tarif_per_jam }}" data-tipe="{{ $ps->tipe }}" data-tv-nomor="{{ $ps->tv ? $ps->tv->nomor_tv : '' }}" {{ old('playstation_id') == $ps->id ? 'selected' : '' }}>
                                {{ $ps->kode_ps }} - {{ $ps->nama_ps }} [{{ $ps->tipe }}] (Rp {{ number_format($ps->tarif_per_jam, 0, ',', '.') }}/jam)
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Duration Selection -->
            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Durasi Bermain</label>
                <div class="col-sm-12 col-md-10">
                    <select class="custom-select col-12 mb-3" id="durasi_pilihan" required>
                        <option value="1" selected>1 Jam</option>
                        <option value="2">2 Jam</option>
                        <option value="3">3 Jam</option>
                        <option value="4">4 Jam</option>
                        <option value="5">5 Jam</option>
                        <option value="custom">Custom Jam...</option>
                        <option value="0">Bebas (Open Play)</option>
                    </select>
                    
                    <div id="custom_durasi_container" style="display: none;">
                        <input class="form-control" type="number" id="durasi_custom" placeholder="Masukkan durasi kustom (dalam jam)" min="1" value="1">
                    </div>

                    <input type="hidden" name="durasi" id="durasi" value="1">
                </div>
            </div>

            <!-- Estimasi Pembayaran (Live Preview Card) -->
            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Estimasi</label>
                <div class="col-sm-12 col-md-10">
                    <div class="card bg-light pd-20" style="border: 1px dashed #007bff;">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-5 text-muted">Tipe {{ isset($type) && $type === 'playbox' ? 'Playbox' : 'PlayStation' }}:</p>
                                <h6 class="mb-15" id="preview-tipe">-</h6>
                                <p class="mb-5 text-muted">Tarif per Jam:</p>
                                <h6 id="preview-tarif">Rp 0</h6>
                            </div>
                            <div class="col-md-6 border-left">
                                <p class="mb-5 text-muted">Total Pembayaran:</p>
                                <h4 class="text-blue font-weight-bold" id="preview-total">Rp 0</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-sm-12 col-md-10 offset-md-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fa fa-play-circle"></i> Mulai Bermain
                    </button>
                    <a href="{{ route('rental.index') }}" class="btn btn-secondary btn-lg">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const psSelect = document.getElementById('playstation_id');
        const durasiPilihan = document.getElementById('durasi_pilihan');
        const durasiCustom = document.getElementById('durasi_custom');
        const customContainer = document.getElementById('custom_durasi_container');
        const durasiHidden = document.getElementById('durasi');

        const previewTipe = document.getElementById('preview-tipe');
        const previewTarif = document.getElementById('preview-tarif');
        const previewTotal = document.getElementById('preview-total');

        const textInput = document.getElementById('customer_name_text');
        const selectEl = document.getElementById('customer_name_select');
        const hiddenInput = document.getElementById('customer_name_hidden');
        const tvIdHidden = document.getElementById('tv_id_hidden');

        function syncSelectedTv() {
            hiddenInput.value = selectEl.value;
            const tvOption = selectEl.options[selectEl.selectedIndex];
            tvIdHidden.value = (tvOption && tvOption.value !== '') ? (tvOption.getAttribute('data-tv-id') || '') : '';
        }

        function updatePreview() {
            const selectedOption = psSelect.options[psSelect.selectedIndex];
            
            let durasi = 1;
            if (durasiPilihan.value === 'custom') {
                customContainer.style.display = 'block';
                durasi = parseInt(durasiCustom.value) || 1;
                if (durasi < 1) durasi = 1;
            } else {
                customContainer.style.display = 'none';
                durasi = parseInt(durasiPilihan.value);
            }

            durasiHidden.value = durasi;

            const isPlayboxPage = {{ isset($type) && $type === 'playbox' ? 'true' : 'false' }};
            let isPlaybox = isPlayboxPage;

            if (selectedOption && selectedOption.value !== "") {
                const tarif = parseInt(selectedOption.getAttribute('data-tarif'));
                const tipe = selectedOption.getAttribute('data-tipe');

                if (tipe && tipe.replace(/\s+/g, '').toUpperCase().includes('PLAYBOX')) {
                    isPlaybox = true;
                }

                previewTipe.textContent = tipe;
                previewTarif.textContent = "Rp " + tarif.toLocaleString('id-ID');
                
                if (durasi === 0) {
                    previewTotal.textContent = "Bebas (Bayar di Akhir)";
                } else {
                    const total = tarif * durasi;
                    previewTotal.textContent = "Rp " + total.toLocaleString('id-ID');
                }
            } else {
                previewTipe.textContent = "-";
                previewTarif.textContent = "Rp 0";
                previewTotal.textContent = "Rp 0";
            }

            const noHpInput = document.getElementById('no_hp');
            const alamatInput = document.getElementById('alamat');
            const noHpMarker = document.getElementById('no_hp_required_marker');
            const alamatMarker = document.getElementById('alamat_required_marker');
            const noHpHelp = document.getElementById('no_hp_help');
            const alamatHelp = document.getElementById('alamat_help');
            const detailsContainer = document.getElementById('customer_details_container');

            const textContainer = document.getElementById('customer_name_input_container');
            const selectContainer = document.getElementById('customer_name_select_container');
            if (!isPlayboxPage) {
                // PlayStation mode
                textContainer.style.display = 'none';
                selectContainer.style.display = 'flex';
                
                textInput.required = false;
                selectEl.required = true;

                if (selectedOption && selectedOption.value !== "") {
                    const tvNomor = selectedOption.getAttribute('data-tv-nomor');
                    selectEl.value = tvNomor ? tvNomor : '';
                    selectEl.disabled = false;
                } else {
                    selectEl.value = '';
                    selectEl.disabled = false;
                }
                syncSelectedTv();
            } else {
                // Playbox mode
                textContainer.style.display = 'flex';
                selectContainer.style.display = 'none';
                
                textInput.required = true;
                selectEl.required = false;

                hiddenInput.value = textInput.value;
                tvIdHidden.value = '';
            }

            if (isPlaybox) {
                detailsContainer.style.display = 'block';
                noHpInput.required = true;
                alamatInput.required = true;
                noHpMarker.style.display = 'inline';
                alamatMarker.style.display = 'inline';
                noHpHelp.textContent = "Wajib diisi karena Anda menyewa unit PLAYBOX (bawa pulang)";
                noHpHelp.className = "form-text text-danger font-weight-bold";
                alamatHelp.textContent = "Wajib diisi karena Anda menyewa unit PLAYBOX (bawa pulang)";
                alamatHelp.className = "form-text text-danger font-weight-bold";
            } else {
                detailsContainer.style.display = 'none';
                noHpInput.required = false;
                alamatInput.required = false;
                noHpInput.value = '';
                alamatInput.value = '';
            }
        }

        if (textInput) {
            textInput.addEventListener('input', function() {
                hiddenInput.value = this.value;
            });
        }
        if (selectEl) {
            selectEl.addEventListener('change', syncSelectedTv);
        }

        psSelect.addEventListener('change', updatePreview);
        durasiPilihan.addEventListener('change', updatePreview);
        durasiCustom.addEventListener('input', updatePreview);
        updatePreview();
    });
</script>
@endsection
