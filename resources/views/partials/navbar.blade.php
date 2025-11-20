<nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo" href="{{ url('/') }}">
            {{-- logo utama --}}
            <img src="{{ asset('static/media/logo.a79624ec.svg') }}" alt="logo">
        </a>
        <a class="navbar-brand brand-logo-mini" href="{{ url('/') }}">
            {{-- logo mini --}}
            <img src="{{ asset('static/media/logo-mini.8aef59918.svg') }}" alt="logo-mini">
        </a>
    </div>

    <div class="navbar-menu-wrapper d-flex align-items-stretch">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button">
            <span class="mdi mdi-menu"></span>
        </button>

        <div class="search-field d-none d-md-block">
            <form class="d-flex align-items-center h-100" action="#">
                <div class="input-group">
                    <div class="input-group-prepend bg-transparent">
                        <span class="input-group-text border-0">
                            <i class="mdi mdi-magnify"></i>
                        </span>
                    </div>
                    <input type="text" class="form-control bg-transparent border-0" placeholder="Search projects">
                </div>
            </form>
        </div>

        <ul class="navbar-nav navbar-nav-right">
            {{-- Profile dropdown --}}
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button">
                    <div class="nav-profile-img">
                        {{-- avatar utama --}}
                        <img src="{{ asset('static/media/face1.42d41e61.jpg') }}" alt="user">
                        <span class="availability-status online"></span>
                    </div>
                    <div class="nav-profile-text">
                        <p class="mb-1 text-black">Bahlil Lahadalia</p>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end navbar-dropdown" aria-labelledby="profileDropdown">
                    <a class="dropdown-item" href="#">
                        <i class="mdi mdi-cached me-2 text-success"></i>
                        Activity Log
                    </a>
                    <a class="dropdown-item" href="#">
                        <i class="mdi mdi-logout me-2 text-primary"></i>
                        Signout
                    </a>
                </div>
            </li>

            {{-- Messages dropdown --}}
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle count-indicator" href="#" id="messageDropdown">
                    <i class="mdi mdi-email-outline"></i>
                    <span class="count-symbol bg-warning"></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end preview-list navbar-dropdown"
                     aria-labelledby="messageDropdown">
                    <h6 class="p-3 mb-0">Messages</h6>
                    <div class="dropdown-divider"></div>

                    <a class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <img src="{{ asset('static/media/face4.d5afae66.jpg') }}" alt="user" class="profile-pic">
                        </div>
                        <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                            <h6 class="preview-subject ellipsis mb-1 font-weight-normal">Mark send you a message</h6>
                            <p class="text-gray mb-0">1 Minutes ago</p>
                        </div>
                    </a>

                    <div class="dropdown-divider"></div>

                    <a class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <img src="{{ asset('static/media/face2.c7e0e382d.jpg') }}" alt="user" class="profile-pic">
                        </div>
                        <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                            <h6 class="preview-subject ellipsis mb-1 font-weight-normal">Cregh send you a message</h6>
                            <p class="text-gray mb-0">15 Minutes ago</p>
                        </div>
                    </a>

                    <div class="dropdown-divider"></div>

                    <a class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <img src="{{ asset('static/media/face3.16e67435.jpg') }}" alt="user" class="profile-pic">
                        </div>
                        <div class="preview-item-content d-flex align-items-start flex-column justify-content-center">
                            <h6 class="preview-subject ellipsis mb-1 font-weight-normal">Profile picture updated</h6>
                            <p class="text-gray mb-0">18 Minutes ago</p>
                        </div>
                    </a>

                    <div class="dropdown-divider"></div>
                    <h6 class="p-3 mb-0 text-center cursor-pointer">4 new messages</h6>
                </div>
            </li>

            {{-- dst: bagian notifikasi / logout boleh tetap seperti punyamu --}}
        </ul>

        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button">
            <span class="mdi mdi-menu"></span>
        </button>
    </div>
</nav>
