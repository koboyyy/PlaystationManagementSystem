<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Rental PS - Sistem Manajemen PlayStation</title>

    <!-- favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ url('asset/vendors/images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ url('asset/vendors/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ url('asset/vendors/images/favicon-16x16.png') }}">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('asset/vendors/styles/core.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/vendors/styles/icon-font.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/src/plugins/datatables/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/src/plugins/datatables/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/vendors/styles/style.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/vendors/styles/neubrutalism.css') }}">
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <div class="header-left">
            <div class="menu-icon dw dw-menu"></div>
        </div>

        <div class="header-right">
            <div class="user-info-dropdown">
                <div class="dropdown">
                    <a class="dropdown-toggle" href="#" data-toggle="dropdown">
                        <span class="user-icon">
                            <img src="{{ url('asset/vendors/images/gamer_avatar.png') }}">
                        </span>


                        <span class="user-name">
                            {{ Auth::check() ? Auth::user()->name : 'Guest' }}
                            @if(Auth::check())
                                <small class="d-block text-muted" style="font-size: 11px; margin-top: -2px;">{{ Auth::user()->role }}</small>
                            @endif
                        </span>
                    </a>

                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            Profil Pengguna
                        </a>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Log Out
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SIDEBAR -->
    <div class="left-side-bar">
        <div class="brand-logo" style="justify-content: center; align-items: center; padding: 10px 0;">
            <a href="{{ url('/dashboard') }}">
                <x-application-logo style="height: 45px; width: auto; border-radius: 8px;" />
            </a>
            <div class="close-sidebar" data-toggle="left-sidebar-close">
                <i class="ion-close-round"></i>
            </div>
        </div>

        <div class="menu-block customscroll">
            <div class="sidebar-menu">
                <ul id="accordion-menu">

                    <li>
                        <a href="{{ url('/dashboard') }}" class="dropdown-toggle no-arrow">
                            <span class="micon dw dw-house-1"></span>
                            <span class="mtext">Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('playstation.index') }}" class="dropdown-toggle no-arrow">
                            <span class="micon dw dw-monitor"></span>
                            <span class="mtext">Data PlayStation</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('tv.index') }}" class="dropdown-toggle no-arrow">
                            <span class="micon dw dw-desktop"></span>
                            <span class="mtext">Data TV</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('customer.index') }}" class="dropdown-toggle no-arrow">
                            <span class="micon dw dw-user-1"></span>
                            <span class="mtext">Pelanggan</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('rental.index') }}" class="dropdown-toggle no-arrow">
                            <span class="micon dw dw-clock"></span>
                            <span class="mtext">Transaksi Rental</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('payment.index') }}" class="dropdown-toggle no-arrow">
                            <span class="micon dw dw-money-2"></span>
                            <span class="mtext">Pembayaran</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('report.index') }}" class="dropdown-toggle no-arrow">
                            <span class="micon dw dw-padnote"></span>
                            <span class="mtext">Laporan</span>
                        </a>
                    </li>

                    @if(Auth::check() && (Auth::user()->isAdmin() || Auth::user()->isPemilik()))
                    <li>
                        <a href="{{ route('user.index') }}" class="dropdown-toggle no-arrow">
                            <span class="micon dw dw-users1"></span>
                            <span class="mtext">Pengguna</span>
                        </a>
                    </li>
                    @endif

                    @if(Auth::check() && Auth::user()->isAdmin())
                    <li>
                        <a href="{{ route('tarif.index') }}" class="dropdown-toggle no-arrow">
                            <span class="micon dw dw-settings"></span>
                            <span class="mtext">Pengaturan Tarif</span>
                        </a>
                    </li>
                    @endif

                </ul>
            </div>
        </div>
    </div>

    <div class="mobile-menu-overlay"></div>

    <!-- CONTENT -->
    <div class="main-container">
        <div class="pd-ltr-20">

            @yield('content')

            <div class="footer-wrap pd-20 mb-20 card-box">
                Created By {{ Auth::check() ? Auth::user()->name : 'Anda' }}
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('asset/vendors/scripts/core.js') }}"></script>
    <script src="{{ asset('asset/vendors/scripts/script.min.js') }}"></script>
    <script src="{{ asset('asset/vendors/scripts/process.js') }}"></script>
    <script src="{{ asset('asset/vendors/scripts/layout-settings.js') }}"></script>

    <script src="{{ asset('asset/src/plugins/apexcharts/apexcharts.min.js') }}"></script>

    <script src="{{ asset('asset/src/plugins/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('asset/src/plugins/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('asset/src/plugins/datatables/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('asset/src/plugins/datatables/js/responsive.bootstrap4.min.js') }}"></script>

    <script src="{{ asset('asset/vendors/scripts/dashboard.js') }}"></script>

    <!-- DATATABLE BUTTON -->
    <script src="{{ asset('asset/src/plugins/datatables/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('asset/src/plugins/datatables/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('asset/src/plugins/datatables/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('asset/src/plugins/datatables/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('asset/src/plugins/datatables/js/buttons.flash.min.js') }}"></script>
    <script src="{{ asset('asset/src/plugins/datatables/js/pdfmake.min.js') }}"></script>
    <script src="{{ asset('asset/src/plugins/datatables/js/vfs_fonts.js') }}"></script>
    <script src="{{ asset('asset/vendors/scripts/datatable-setting.js') }}"></script>
    <script src="{{ asset('asset/vendors/scripts/password-toggle.js') }}"></script>

</body>

</html>