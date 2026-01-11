@extends('layouts.web')

@section('title', $portfolio->title)

@section('meta_description', $portfolio->description)

@section('content')

<!-- HEADER -->
<section class="bg-slate-900 text-white py-24">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <span class="inline-block mb-4 text-sm bg-emerald-500/10 text-emerald-400 px-4 py-1 rounded-full">
            {{ $portfolio->category }}
        </span>

        <h1 class="text-4xl md:text-5xl font-bold tracking-tight">
            {{ $portfolio->title }}
        </h1>

        <p class="mt-6 text-gray-300 text-lg max-w-2xl mx-auto">
            Sistem berbasis web yang dirancang untuk membantu operasional bisnis
            berjalan lebih rapi, efisien, dan terkontrol.
        </p>
    </div>
</section>

<!-- CONTENT -->
<section class="py-24 bg-white">
    <div class="max-w-5xl mx-auto px-6">

        @if($portfolio->image)
            <img
                src="{{ asset('storage/' . $portfolio->image) }}"
                alt="{{ $portfolio->title }}"
                class="w-full rounded-3xl shadow-xl mb-16"
            >
        @endif

        <div class="grid md:grid-cols-3 gap-10 mb-20">

            <div>
                <h3 class="font-semibold text-slate-900 mb-2">Jenis Sistem</h3>
                <p class="text-gray-600">{{ $portfolio->category }}</p>
            </div>

            <div>
                <h3 class="font-semibold text-slate-900 mb-2">Platform</h3>
                <p class="text-gray-600">Web-based System</p>
            </div>

            <div>
                <h3 class="font-semibold text-slate-900 mb-2">Tujuan</h3>
                <p class="text-gray-600">Efisiensi & kontrol operasional</p>
            </div>

        </div>

        <div class="prose prose-lg max-w-none text-gray-700 mb-20">
            <h2>Ringkasan Proyek</h2>
            <p>
                {{ $portfolio->description }}
            </p>

            <h2>Permasalahan yang Dihadapi</h2>
            <p>
                Sebelum sistem ini dikembangkan, pengelolaan data masih dilakukan
                secara manual dan terpisah, sehingga menyulitkan pemantauan,
                pencatatan, serta pengambilan keputusan operasional.
            </p>

            <h2>Solusi yang Kami Bangun</h2>
            <p>
                Kami merancang sistem berbasis web yang terintegrasi untuk membantu
                pengelolaan data, monitoring aktivitas, dan laporan bisnis secara
                real-time melalui satu dashboard.
            </p>
        </div>

        @if($portfolio->images->count())
            <div class="relative mb-20">

                <button
                    onclick="slidePrev()"
                    class="absolute -left-6 top-1/2 -translate-y-1/2 bg-black/60 text-white p-3 rounded-full z-10 hover:bg-black"
                >‹</button>

                <div id="gallerySlider" class="flex gap-6 overflow-hidden">
                    @foreach($portfolio->images as $img)
                        <img
                            src="{{ asset('storage/' . $img->image) }}"
                            class="w-80 h-52 object-cover rounded-2xl cursor-pointer hover:opacity-80 transition shrink-0"
                            onclick="openLightbox('{{ asset('storage/' . $img->image) }}')"
                        >
                    @endforeach
                </div>

                <button
                    onclick="slideNext()"
                    class="absolute -right-6 top-1/2 -translate-y-1/2 bg-black/60 text-white p-3 rounded-full z-10 hover:bg-black"
                >›</button>

            </div>
        @endif

        <div class="text-center">
            <h3 class="text-2xl font-semibold text-slate-900 mb-4">
                Ingin Sistem Serupa untuk Bisnis Anda?
            </h3>
            <p class="text-gray-600 mb-8">
                Setiap sistem dirancang sesuai kebutuhan dan alur kerja bisnis.
                Konsultasikan kebutuhan Anda dan kami bantu merancang solusinya.
            </p>

            <a href="/contact"
               class="inline-flex items-center gap-2 bg-slate-900 text-white px-10 py-4 rounded-xl font-semibold hover:bg-slate-800 transition">
                Konsultasi Gratis
                <span>→</span>
            </a>
        </div>

    </div>
</section>


@endsection
