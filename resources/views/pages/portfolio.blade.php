@extends('layouts.web')

@section('title', 'Portofolio Proyek')

@section('meta_description', 'Portofolio proyek StudioProjectID dalam pembuatan sistem custom, sistem gym, dan sistem UMKM.')

@section('og_title', 'Portofolio StudioProjectID')
@section('og_description', 'Lihat beberapa proyek sistem yang telah kami kembangkan.')

@section('content')

@php
    use App\Models\Portfolio;

    $portfolios = Portfolio::where('is_published', true)
        ->latest()
        ->get();
@endphp

<!-- HEADER -->
<section class="bg-slate-900 text-white py-24">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold tracking-tight">
            Portofolio Proyek Sistem
        </h1>
        <p class="mt-6 text-gray-300 text-lg max-w-2xl mx-auto">
            Beberapa sistem berbasis web yang kami rancang dan kembangkan
            untuk membantu operasional bisnis berjalan lebih efisien.
        </p>
    </div>
</section>

<!-- PORTFOLIO LIST -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">

        <div class="grid md:grid-cols-3 gap-10">

            @forelse($portfolios as $item)
                <a href="{{ url('/portfolio/' . $item->slug) }}"
                   class="group bg-white rounded-3xl overflow-hidden border shadow-sm hover:shadow-xl transition transform hover:-translate-y-1">

                    <!-- IMAGE -->
                    @if($item->image)
                        <img
                            src="{{ asset('storage/' . $item->image) }}"
                            alt="{{ $item->title }}"
                            loading="lazy"
                            class="w-full h-56 object-cover transition duration-300 group-hover:scale-105"
                        >
                    @else
                        <div class="h-56 bg-gray-100 flex items-center justify-center text-gray-400">
                            Preview Sistem
                        </div>
                    @endif

                    <!-- CONTENT -->
                    <div class="p-6">

                        @if($item->category)
                            <span class="inline-block text-xs font-medium bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full mb-3">
                                {{ $item->category }}
                            </span>
                        @endif

                        <h3 class="text-lg font-semibold text-slate-900 mb-2">
                            {{ $item->title }}
                        </h3>

                        <p class="text-gray-600 text-sm leading-relaxed line-clamp-2 mb-4">
                            {{ $item->description }}
                        </p>

                        <span class="inline-flex items-center text-sm font-medium text-emerald-600">
                            Lihat Detail Sistem
                            <span class="ml-1 transition group-hover:translate-x-1">→</span>
                        </span>

                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center text-gray-500">
                    Portofolio belum tersedia.
                </div>
            @endforelse

        </div>

    </div>
</section>


<!-- CTA -->
<section class="py-28 bg-gray-50 text-center">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-3xl md:text-4xl font-semibold text-slate-900">
            Ingin Sistem Seperti Ini untuk Bisnis Anda?
        </h2>
        <p class="mt-6 text-gray-600 text-lg">
            Setiap sistem dirancang berdasarkan kebutuhan dan alur kerja bisnis.
            Konsultasikan kebutuhan Anda dan kami bantu merancang solusinya.
        </p>

        <a href="/contact"
           class="inline-flex items-center gap-2 mt-10 bg-slate-900 text-white px-10 py-4 rounded-xl font-semibold hover:bg-slate-800 transition">
            Konsultasi Gratis
            <span>→</span>
        </a>
    </div>
</section>

@endsection
