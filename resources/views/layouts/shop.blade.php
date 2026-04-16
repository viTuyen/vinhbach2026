<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Đặc sản Vinh Bách · FreshGreen')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    @include('partials.shop-header')
    <div class="pt-[73px]">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 lg:px-8 pt-4">
                <p class="rounded-lg border border-[var(--primary)]/30 bg-[var(--primary)]/10 px-4 py-2 text-sm text-[var(--foreground)]">{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 lg:px-8 pt-4">
                <p class="rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-800">{{ session('error') }}</p>
            </div>
        @endif
        @yield('content')
    </div>
    @include('partials.shop-footer')
    @stack('scripts')
</body>
</html>
