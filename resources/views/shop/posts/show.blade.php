@extends('layouts.shop')

@section('title', $post->title . ' · Đặc sản Vinh Bách')

@section('content')
    @php $thumb = $post->getThumbnailUrl(); @endphp

    <section class="border-b border-[var(--border)] bg-[var(--muted)]/40 py-8">
        <div class="mx-auto max-w-4xl px-4 lg:px-8">
            <nav class="mb-4 flex items-center gap-2 text-sm text-[var(--muted-foreground)]">
                <a href="{{ route('home') }}" class="hover:text-[var(--primary)]">Trang chủ</a>
                <span>/</span>
                <a href="{{ route('posts.index') }}" class="hover:text-[var(--primary)]">Bài viết</a>
                <span>/</span>
                <span class="text-[var(--foreground)]">{{ Str::limit($post->title, 40) }}</span>
            </nav>
            @if ($post->published_at)
                <p class="mb-2 text-sm text-[var(--muted-foreground)]">{{ $post->published_at->format('d/m/Y') }}</p>
            @endif
            <h1 class="font-serif text-2xl font-bold text-[var(--foreground)] md:text-3xl lg:text-4xl leading-tight">{{ $post->title }}</h1>
            @if ($post->excerpt)
                <p class="mt-4 text-lg leading-relaxed text-[var(--muted-foreground)]">{{ $post->excerpt }}</p>
            @endif
        </div>
    </section>

    <section class="bg-[var(--background)] py-10 md:py-16">
        <div class="mx-auto max-w-4xl px-4 lg:px-8">
            @if ($thumb)
                <div class="mb-8 aspect-video overflow-hidden rounded-2xl">
                    <img src="{{ $thumb }}" alt="{{ $post->title }}" class="h-full w-full object-cover">
                </div>
            @endif

            @if ($post->content)
                <div class="prose prose-lg max-w-none leading-relaxed text-[var(--foreground)]">
                    {!! $post->content !!}
                </div>
            @endif

            <div class="mt-10 pt-8 border-t border-[var(--border)]">
                <a href="{{ route('posts.index') }}" class="text-sm font-medium text-[var(--primary)] hover:underline">← Xem tất cả bài viết</a>
            </div>
        </div>
    </section>
@endsection
