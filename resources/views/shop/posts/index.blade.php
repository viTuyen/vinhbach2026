@extends('layouts.shop')

@section('title', 'Bài viết · Đặc sản Vinh Bách')

@section('content')
    <section class="border-b border-[var(--border)] bg-[var(--muted)]/40 py-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <p class="mb-2 text-sm font-medium uppercase tracking-wider text-[var(--primary)]">Câu chuyện của chúng tôi</p>
            <h1 class="font-serif text-3xl font-bold text-[var(--foreground)] md:text-4xl">Bài viết</h1>
        </div>
    </section>

    <section class="bg-[var(--background)] py-12 md:py-16">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            @if ($posts->count() > 0)
                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        @php $thumb = $post->getThumbnailUrl() ?? asset('placeholder.jpg'); @endphp
                        <a href="{{ route('posts.show', $post->slug) }}" class="group overflow-hidden rounded-2xl border border-[var(--border)] bg-[var(--card)] transition-all duration-300 hover:shadow-lg flex flex-col">
                            <div class="aspect-video overflow-hidden bg-[var(--muted)]">
                                <img src="{{ $thumb }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy"
                                    onerror="this.src='{{ asset('placeholder.jpg') }}'">
                            </div>
                            <div class="flex flex-1 flex-col p-5">
                                @if ($post->published_at)
                                    <p class="mb-2 text-xs text-[var(--muted-foreground)]">{{ $post->published_at->format('d/m/Y') }}</p>
                                @endif
                                <h2 class="font-serif text-lg font-semibold leading-snug text-[var(--foreground)] group-hover:text-[var(--primary)] mb-2">{{ $post->title }}</h2>
                                @if ($post->excerpt)
                                    <p class="flex-1 text-sm leading-relaxed text-[var(--muted-foreground)] line-clamp-3">{{ $post->excerpt }}</p>
                                @endif
                                <span class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-[var(--primary)]">Đọc tiếp →</span>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="mt-10">{{ $posts->links() }}</div>
            @else
                <div class="rounded-xl border border-[var(--border)] p-16 text-center text-[var(--muted-foreground)]">
                    Chưa có bài viết nào.
                </div>
            @endif
        </div>
    </section>
@endsection
