<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        {{-- Profile di atas --}}
        <li class="nav-item nav-profile">
            <a href="#" class="nav-link">
                <div class="nav-profile-image">
                    <img src="{{ asset('static/media/face1.42d41e61.jpg') }}" alt="profile">
                    <span class="login-status online"></span>
                </div>
                <div class="nav-profile-text">
                    <span class="font-weight-bold mb-2">Bahlil Lahadalia</span>
                    <span class="text-secondary text-small">Pengangguran</span>
                </div>
                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
            </a>
        </li>

        <li class="nav-item nav-category">Navigation</li>

        {{-- Dashboard (kalau belum ada halamannya, bisa diarahkan ke "/") --}}
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/') }}">
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
            </a>
        </li>

        {{-- General Pages / Blank Page – ini yang penting buat tugas --}}
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/blank') }}">
                <span class="menu-title">Blank Page</span>
                <i class="mdi mdi-file-outline menu-icon"></i>
            </a>
        </li>

        {{-- Link ke dokumentasi template (opsional) --}}
        <li class="nav-item">
            <a class="nav-link"
               href="http://bootstrapdash.com/demo/purple-react-free/documentation/documentation.html"
               rel="noopener noreferrer"
               target="_blank">
                <span class="menu-title">Documentation</span>
                <i class="mdi mdi-file-document-box menu-icon"></i>
            </a>
        </li>
    </ul>
</nav>
