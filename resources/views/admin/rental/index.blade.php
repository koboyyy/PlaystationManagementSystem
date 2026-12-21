{{--
    Halaman Rental Berjalan.
    Menampilkan kartu informasi unit PlayStation/Playbox yang sedang aktif beserta hitung mundur (timer) real-time.
--}}
@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Transaksi Rental</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Rental Berjalan</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6 col-sm-12 text-right d-flex justify-content-end align-items-center" style="gap: 10px;">
                <a class="btn btn-primary" href="{{ route('rental.create', ['type' => 'playstation']) }}">
                    <i class="fa fa-gamepad"></i> Rental PlayStation
                </a>
                <a class="btn btn-info" href="{{ route('rental.create', ['type' => 'playbox']) }}">
                    <i class="fa fa-archive"></i> Rental Playbox
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        @forelse($activeRentals as $rental)
        <div class="col-xl-4 col-lg-6 col-md-6 mb-30 rental-card" id="rental-card-{{ $rental->id }}">
            <div class="card-box height-100-p pd-20 timer-card" style="position: relative; transition: all 0.3s ease-in-out;">
                
                <!-- PS Badge -->
                <div class="d-flex justify-content-between align-items-center mb-15">
                    <span class="badge badge-primary font-14 px-3 py-2">{{ $rental->playstation->kode_ps }}</span>
                    <span class="text-muted font-14">
                        @if($rental->tv)
                            <i class="fa fa-television"></i> {{ $rental->tv->nomor_tv }}
                        @elseif($rental->playstation->tv)
                            <i class="fa fa-television"></i> {{ $rental->playstation->tv->nomor_tv }}
                        @else
                            <i class="fa fa-television"></i> {{ $rental->playstation->tipe }}
                        @endif
                    </span>
                </div>

                <!-- Customer Details -->
                <div class="mb-20">
                    <h5 class="weight-600 mb-5">
                        @if($rental->tv)
                            {{ $rental->tv->nomor_tv }}
                        @elseif($rental->playstation->tv)
                            {{ $rental->playstation->tv->nomor_tv }}
                        @else
                            {{ $rental->customer->nama }}
                        @endif
                    </h5>
                    <p class="text-muted font-12 mb-0">Mulai : <strong>{{ $rental->jam_mulai->format('H:i') }}</strong></p>
                    <p class="text-muted font-12">Selesai : <strong>{{ $rental->jam_selesai ? $rental->jam_selesai->format('H:i') : '-' }}</strong> ({{ $rental->durasi == 0 ? 'Bebas' : $rental->durasi . ' Jam' }})</p>
                </div>

                <!-- Timer / Sisa Waktu -->
                <div class="bg-light pd-15 rounded mb-20 text-center timer-container" style="border: 1px solid #e2e8f0;">
                    <div class="text-muted font-12 mb-5 uppercase weight-600 letter-spacing-1">
                        {{ $rental->durasi == 0 ? 'Waktu Bermain' : 'Sisa Waktu' }}
                    </div>
                    <div class="h3 mb-0 font-weight-bold countdown-timer" 
                         id="timer-{{ $rental->id }}" 
                         data-end-time="{{ $rental->jam_selesai ? $rental->jam_selesai->toIso8601String() : '' }}"
                         data-start-time="{{ $rental->jam_mulai->toIso8601String() }}"
                         data-kode-ps="{{ $rental->playstation->kode_ps }}">
                         --:--:--
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-flex justify-content-between align-items-center">
                    <span class="font-14 text-blue font-weight-bold">
                        @if($rental->durasi == 0)
                            Rp {{ number_format($rental->playstation->tarif_per_jam, 0, ',', '.') }}/jam
                        @else
                            Rp {{ number_format($rental->total_bayar, 0, ',', '.') }}
                        @endif
                    </span>
                    <div class="d-flex align-items-center" style="gap: 8px;">
                        <!-- Tambah Waktu Button -->
                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#addTimeModal-{{ $rental->id }}">
                            <i class="fa fa-plus-circle"></i> + Waktu
                        </button>

                        <form action="{{ route('rental.stop', $rental->id) }}" method="POST" class="mb-0">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fa fa-stop-circle"></i> Selesai
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Tambah Waktu (Neubrutalism Style) -->
            <div class="modal fade" id="addTimeModal-{{ $rental->id }}" tabindex="-1" role="dialog" aria-labelledby="addTimeModalLabel-{{ $rental->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="border: var(--neo-border); box-shadow: var(--neo-shadow-size) var(--neo-shadow-size) 0px 0px var(--neo-dark); border-radius: 12px; background-color: var(--neo-card-bg);">
                        <div class="modal-header" style="border-bottom: var(--neo-border); background-color: var(--neo-primary); border-top-left-radius: 9px; border-top-right-radius: 9px;">
                            <h5 class="modal-title font-weight-bold text-dark" id="addTimeModalLabel-{{ $rental->id }}">
                                <i class="fa fa-plus-circle"></i> Tambah Waktu Rental
                            </h5>
                            <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close" style="opacity: 1;">
                                <span aria-hidden="true" style="font-weight: 800; font-size: 24px;">&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('rental.add-time', $rental->id) }}" method="POST">
                            @csrf
                            <div class="modal-body text-left">
                                <div class="bg-light pd-15 rounded mb-20 text-left" style="border: 2px solid var(--neo-dark); box-shadow: 3px 3px 0px var(--neo-dark);">
                                    <div class="row">
                                        <div class="col-6">
                                            <small class="text-muted d-block uppercase weight-600 font-10">Pelanggan</small>
                                            <strong class="font-14 text-dark">{{ $rental->customer->nama }}</strong>
                                        </div>
                                        <div class="col-6 text-right">
                                            <small class="text-muted d-block uppercase weight-600 font-10">PlayStation</small>
                                            <strong class="font-14 text-dark">{{ $rental->playstation->kode_ps }} ({{ $rental->playstation->tipe }})</strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group text-left">
                                    <label for="durasi_pilihan-{{ $rental->id }}">Durasi Tambahan</label>
                                    <select class="form-control select-duration" name="durasi_pilihan" id="durasi_pilihan-{{ $rental->id }}" data-id="{{ $rental->id }}" required>
                                        <option value="0.5">30 Menit (0.5 Jam)</option>
                                        <option value="1" selected>1 Jam</option>
                                        <option value="2">2 Jam</option>
                                        <option value="3">3 Jam</option>
                                        <option value="custom">Kustom Waktu...</option>
                                    </select>
                                </div>

                                <!-- Custom Duration Input Container (hidden by default) -->
                                <div id="custom-duration-container-{{ $rental->id }}" style="display: none; border-top: 2px dashed var(--neo-dark); padding-top: 15px; margin-top: 15px;">
                                    <div class="row text-left">
                                        <div class="col-7">
                                            <div class="form-group mb-0">
                                                <label for="custom_durasi-{{ $rental->id }}">Durasi Kustom</label>
                                                <input type="number" class="form-control custom-durasi-input" name="custom_durasi" id="custom_durasi-{{ $rental->id }}" min="0.01" max="1440" step="any" placeholder="Contoh: 45">
                                            </div>
                                        </div>
                                        <div class="col-5">
                                            <div class="form-group mb-0">
                                                <label for="custom_satuan-{{ $rental->id }}">Satuan</label>
                                                <select class="form-control custom-satuan-select" name="custom_satuan" id="custom_satuan-{{ $rental->id }}" data-id="{{ $rental->id }}">
                                                    <option value="menit" selected>Menit</option>
                                                    <option value="jam">Jam</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <small class="form-text text-muted mt-1 text-left">Total durasi rental maksimal 24 jam.</small>
                                </div>
                            </div>
                            <div class="modal-footer" style="border-top: var(--neo-border); justify-content: flex-end; gap: 10px;">
                                <button type="button" class="btn btn-secondary text-dark" data-dismiss="modal" style="margin: 0;">Batal</button>
                                <button type="submit" class="btn btn-primary text-dark" style="margin: 0;">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card-box pd-40 text-center">
                <div class="text-muted mb-20" style="font-size: 48px;">
                    <i class="fa fa-gamepad"></i>
                </div>
                <h4 class="h4 text-secondary mb-15">Tidak Ada PlayStation yang Sedang Rental</h4>
                <p class="max-width-500 mx-auto text-muted mb-25">Semua PlayStation saat ini dalam status kosong atau maintenance. Mulai rental baru untuk mengisi unit.</p>
                <div class="d-flex justify-content-center flex-wrap" style="gap: 10px;">
                    <a href="{{ route('rental.create', ['type' => 'playstation']) }}" class="btn btn-primary">
                        <i class="fa fa-gamepad"></i> Rental PlayStation
                    </a>
                    <a href="{{ route('rental.create', ['type' => 'playbox']) }}" class="btn btn-info">
                        <i class="fa fa-archive"></i> Rental Playbox
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Countdown Logic -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Toggle Custom Duration Input
        const durationSelects = document.querySelectorAll('.select-duration');
        durationSelects.forEach(select => {
            select.addEventListener('change', function() {
                const id = this.getAttribute('data-id');
                const customContainer = document.getElementById(`custom-duration-container-${id}`);
                const customInput = document.getElementById(`custom_durasi-${id}`);
                
                if (this.value === 'custom') {
                    customContainer.style.display = 'block';
                    customInput.setAttribute('required', 'required');
                    customInput.focus();
                } else {
                    customContainer.style.display = 'none';
                    customInput.removeAttribute('required');
                    customInput.value = '';
                }
            });
        });
        // Update max attribute based on custom unit (menit vs jam)
        const unitSelects = document.querySelectorAll('.custom-satuan-select');
        unitSelects.forEach(select => {
            select.addEventListener('change', function() {
                const id = this.getAttribute('data-id');
                const customInput = document.getElementById(`custom_durasi-${id}`);
                if (customInput) {
                    customInput.max = this.value === 'jam' ? '24' : '1440';
                }
            });
        });

        // Request notification permission
        if (Notification.permission !== "granted" && Notification.permission !== "denied") {
            Notification.requestPermission();
        }

        const timers = document.querySelectorAll('.countdown-timer');
        const notified = {}; // Prevent multiple notifications for the same rental

        function updateTimers() {
            timers.forEach(timer => {
                const id = timer.id;
                const endTimeAttr = timer.getAttribute('data-end-time');
                const startTimeAttr = timer.getAttribute('data-start-time');
                const kodePs = timer.getAttribute('data-kode-ps');
                const now = new Date().getTime();
                const card = timer.closest('.timer-card');

                if (!endTimeAttr) {
                    // Bebas / Open Play: Count-up (Elapsed time)
                    const startTime = new Date(startTimeAttr).getTime();
                    const elapsed = now - startTime;

                    const hours = Math.floor(elapsed / (1000 * 60 * 60));
                    const minutes = Math.floor((elapsed % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((elapsed % (1000 * 60)) / 1000);

                    const pad = (num) => String(num).padStart(2, '0');
                    timer.innerHTML = `${pad(hours)}:${pad(minutes)}:${pad(seconds)}`;
                    timer.style.color = "#007bff"; // Blue for active open play
                } else {
                    // Fixed Duration: Count-down (Remaining time)
                    const endTime = new Date(endTimeAttr).getTime();
                    const distance = endTime - now;

                    if (distance < 0) {
                        timer.innerHTML = "00:00:00";
                        timer.style.color = "#dc3545";
                        
                        if (card) {
                            card.style.border = "2px solid #dc3545";
                            card.style.backgroundColor = "#fff5f5";
                        }

                        // Trigger browser notification once
                        if (!notified[id]) {
                            notified[id] = true;
                            
                            // Push text warning
                            const alertBox = document.createElement('div');
                            alertBox.className = "alert alert-danger alert-dismissible fade show mb-20";
                            alertBox.innerHTML = `<strong>Pemberitahuan!</strong> Waktu bermain untuk PlayStation <strong>${kodePs}</strong> telah habis. <button type="button" class="close" data-dismiss="alert">&times;</button>`;
                            
                            const minHeight200px = document.querySelector('.min-height-200px');
                            if (minHeight200px) {
                                minHeight200px.insertBefore(alertBox, minHeight200px.childNodes[2] || minHeight200px.firstChild);
                            }

                            // System Notification
                            if (Notification.permission === "granted") {
                                new Notification("Waktu Rental Habis!", {
                                    body: `${kodePs} - Waktu bermain telah habis`,
                                    icon: "{{ url('asset/vendors/images/deskapp-logo.svg') }}"
                                });
                            }
                        }
                    } else {
                        const hours = Math.floor(distance / (1000 * 60 * 60));
                        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                        const pad = (num) => String(num).padStart(2, '0');
                        timer.innerHTML = `${pad(hours)}:${pad(minutes)}:${pad(seconds)}`;
                    }
                }
            });
        }

        updateTimers();
        setInterval(updateTimers, 1000);
    });
</script>
@endsection
