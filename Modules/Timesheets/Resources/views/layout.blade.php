<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Bảng chấm công</title>
    <link rel="stylesheet" href="{{ asset('assets/training/examples.css') }}">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border-bottom: 1px solid #dde5e1; padding: .6rem; text-align: left; vertical-align: top; }
        .scroll { overflow-x: auto; }
        .panel { margin-bottom: 1.25rem; }
    </style>
</head>
<body>
<header class="topbar"><a href="/">ERP<span>.CORE</span></a><span>Bảng chấm công</span>
    <form action="{{ route('logout') }}" method="post">@csrf<button class="link">Đăng xuất</button></form>
</header>
<main>
    <nav class="breadcrumbs"><a href="/">Ứng dụng</a><span>/</span><span>Bảng chấm công</span></nav>
    <header class="hero"><span class="eyebrow">Timesheets / Bản thử TV2</span><h1>@yield('title')</h1></header>
    <nav class="docs">
        <a href="{{ route('modules.timesheets.timers.index') }}">Bộ đếm giờ</a>
        <a href="{{ route('modules.timesheets.adjustments.index') }}">Điều chỉnh giờ</a>
        <a href="/modules/timesheets/examples">Trang thực hành mẫu</a>
    </nav>
    @yield('content')
</main>
</body>
</html>
