@extends('layouts.public')

@php
    $seoTitle = 'Blog | '.(\App\Models\Setting::current()->site_name ?? config('app.name'));
    $seoDescription = 'Travel guides, tips and updates for pilgrims planning Hajj and Umrah.';
@endphp

@section('content')
    <x-page-hero image="public/banner/6.png" title="Blog" />

        <h2 class="blog-info-title">
            Blog
        </h2>


    <section class="py-12 sm:py-16">
        <div class="container-p">
            @if ($blogs->isEmpty())
                <div class="text-center py-16">
                    <p class="font-poppins font-medium mb-1" style="color: var(--p-navy);">No blog posts yet</p>
                    <p class="text-sm" style="color: var(--p-grey);">Check back soon for travel guides and updates.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                    @foreach ($blogs as $blog)
                        <a href="{{ route('content.show', $blog) }}" class="card-p flex flex-col group">
                            <div class="h-48 overflow-hidden shrink-0" style="background: var(--p-light-grey);">
                                @if ($blog->featured_image)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($blog->featured_image) }}" alt="{{ $blog->featured_image_alt ?: $blog->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @endif
                            </div>
                            <div class="p-5">
                                <div class="text-xs mb-2" style="color: var(--p-primary);">{{ $blog->published_at?->format('d M Y') }}</div>
                                <h2 class="font-poppins font-semibold mb-2 leading-snug group-hover:opacity-70" style="color: var(--p-navy);">{{ $blog->title }}</h2>
                                <p class="text-sm leading-relaxed" style="color: var(--p-grey);">{{ Str::limit(strip_tags($blog->content), 110) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
                {{ $blogs->links() }}
            @endif
        </div>
    </section>
@endsection

@push('head')
<style>

    .blog-info-title {
        font-family: "Poppins", Sans-serif;
        font-size: 36px;
        font-weight: 600;
        line-height: 0px;
        letter-spacing: -0.8px;
        color: #1A2B48;
        text-align: center;
        display: flex;
        flex-direction: column;
        padding-top: 50px;
    }

</style>
@endpush