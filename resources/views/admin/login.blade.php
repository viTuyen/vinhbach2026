<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập Admin · Đặc sản Vinh Bách</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[var(--muted)]/40 px-4">
    <div class="w-full max-w-sm rounded-xl border border-[var(--border)] bg-[var(--card)] p-8 shadow-sm">
        <h1 class="mb-6 font-serif text-xl font-bold text-[var(--foreground)]">Admin</h1>
        <form method="post" action="{{ route('admin.login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-sm text-[var(--muted-foreground)]">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm outline-none focus:border-[var(--primary)]">
            </div>
            @error('email')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
            <div>
                <label class="mb-1 block text-sm text-[var(--muted-foreground)]">Mật khẩu</label>
                <input type="password" name="password" required
                    class="w-full rounded-md border border-[var(--border)] px-3 py-2 text-sm outline-none focus:border-[var(--primary)]">
            </div>
            @error('password')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
            <button type="submit" class="w-full rounded-md bg-[var(--primary)] py-2.5 text-sm font-medium text-[var(--primary-foreground)] hover:bg-[var(--primary)]/90">Đăng nhập</button>
        </form>
    </div>
</body>
</html>
