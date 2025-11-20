<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Purple Layout')</title>

    {{-- CSS Purple hasil build React --}}
    <link rel="stylesheet" href="{{ asset('static/css/4.687196e3.chunk.css') }}">
    <link rel="stylesheet" href="{{ asset('static/css/main.d227dcc7.chunk.css') }}">

    {{-- CSS Material Design Icons (biar .mdi muncul) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@5.9.55/css/materialdesignicons.min.css">


</head>
<body>
    <div class="container-scroller">

        {{-- NAVBAR --}}
        @includeIf('partials.navbar')

        <div class="container-fluid page-body-wrapper">

            {{-- SIDEBAR --}}
            @includeIf('partials.sidebar')

            <div class="main-panel">
                <div class="content-wrapper py-4">
                    @yield('content')
                </div>
            </div>

        </div>
    </div>

    {{-- Tidak pakai Bootstrap CDN, tidak pakai JS lain --}}
</body>
</html>
