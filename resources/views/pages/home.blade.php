@extends('layouts.web')

@section('title', 'Jasa Pembuatan Sistem & Website Custom')

@section('meta_description', 'StudioProjectID menyediakan jasa pembuatan sistem dan website custom profesional untuk UMKM, gym, dan bisnis sejak 2023.')

@section('og_title', 'StudioProjectID - Jasa Pembuatan Sistem')
@section('og_description', 'Solusi sistem dan website custom sesuai kebutuhan bisnis Anda.')

@section('content')

<!-- HERO -->
<section class="bg-slate-900 text-white py-24">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

        <!-- LEFT -->
        <div>
            <h1 class="text-4xl md:text-6xl font-bold leading-[1.1] tracking-tight">
                Bangun Sistem Bisnis yang
                <span class="text-emerald-400">Efisien & Siap Berkembang</span>
            </h1>

            <p class="mt-6 text-gray-300 text-lg leading-relaxed max-w-xl">
                Kami membantu bisnis membangun sistem custom yang disesuaikan
                dengan alur kerja — scalable, efisien, dan siap dikembangkan.
            </p>

            <!-- CHECKLIST -->
            <ul class="mt-8 space-y-4 text-gray-200 text-base">
                <li class="flex items-center gap-3">
                    <span class="text-emerald-400">✔</span>
                    Sistem custom sesuai kebutuhan bisnis
                </li>
                <li class="flex items-center gap-3">
                    <span class="text-emerald-400">✔</span>
                    Dashboard admin & multi-role user
                </li>
                <li class="flex items-center gap-3">
                    <span class="text-emerald-400">✔</span>
                    Support & pengembangan jangka panjang
                </li>
            </ul>

            <!-- CTA -->
            <div class="mt-10 flex flex-wrap gap-4">
                <a href="/contact"
                   class="bg-emerald-500 hover:bg-emerald-600 text-white px-8 py-4 rounded-lg font-semibold text-lg transition transform hover:-translate-y-0.5 hover:shadow-xl active:translate-y-0">
                    Konsultasi Gratis
                </a>

                <a href="/portfolio"
                   class="border border-gray-500 px-8 py-4 rounded-lg hover:bg-white hover:text-slate-900 text-lg link-underline">
                    Lihat Portfolio
                </a>
            </div>

            <!-- GUARANTEE -->
            <p class="mt-4 text-sm text-gray-400">
                ✔ Konsultasi gratis & tanpa komitmen
            </p>
        </div>

        <!-- RIGHT (VISUAL PLACEHOLDER) -->
        <div class="hidden md:flex justify-center">
            <img
                src="{{ asset('images/hero-dashboard.png') }}"
                alt="Contoh Sistem Dashboard"
                loading="lazy"
                class="w-full max-w-md rounded-3xl shadow-2xl transition transform hover:-translate-y-1"
            >
        </div>

    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <!-- ABOUT -->
        <h2 class="text-3xl md:text-4xl font-bold text-slate-800">
            Tentang StudioProjectID
        </h2>

        <p class="mt-6 text-gray-600 leading-relaxed max-w-3xl mx-auto text-lg">
            StudioProjectID adalah penyedia jasa pembuatan sistem berbasis web
            yang membantu bisnis membangun sistem digital yang rapi,
            efisien, dan siap berkembang — bukan sekadar website.
        </p>

        <!-- TRUST STATS -->
        <div class="mt-14 grid sm:grid-cols-3 gap-10">

            <div>
                <div class="text-4xl font-bold text-slate-900">
                    2023
                </div>
                <p class="text-gray-600 mt-2">
                    Berpengalaman membangun sistem bisnis
                </p>
            </div>

            <div>
                <div class="text-4xl font-bold text-slate-900">
                    14
                </div>
                <p class="text-gray-600 mt-2">
                    Sistem & proyek dikembangkan
                </p>
            </div>

            <div>
                <div class="text-4xl font-bold text-slate-900">
                    Long-Term
                </div>
                <p class="text-gray-600 mt-2">
                    Support & pengembangan berkelanjutan
                </p>
            </div>

        </div>

    </div>
</section>

<!-- FEATURES -->
<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">

        <!-- HEADING -->
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight">
                Solusi Sistem yang Kami Bangun
            </h2>
            <p class="mt-4 text-gray-600">
                Kami membangun sistem yang benar-benar digunakan,
                disesuaikan dengan alur kerja bisnis Anda.
            </p>
        </div>

        <!-- GRID -->
        <div class="mt-16 grid sm:grid-cols-2 lg:grid-cols-4 gap-8">

            <!-- ITEM -->
            <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-lg transition">
                <div class="text-emerald-500 text-3xl mb-4">
                    🧩
                </div>
                <h3 class="font-semibold text-lg text-slate-800 mb-2">
                    Sistem Custom
                </h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Sistem dibuat sesuai kebutuhan dan alur bisnis,
                    bukan menggunakan template siap pakai.
                </p>
            </div>

            <!-- ITEM -->
            <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-lg transition">
                <div class="text-emerald-500 text-3xl mb-4">
                    📊
                </div>
                <h3 class="font-semibold text-lg text-slate-800 mb-2">
                    Dashboard & Admin
                </h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Kelola data, laporan, dan aktivitas bisnis
                    melalui dashboard yang rapi dan mudah digunakan.
                </p>
            </div>

            <!-- ITEM -->
            <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-lg transition">
                <div class="text-emerald-500 text-3xl mb-4">
                    👥
                </div>
                <h3 class="font-semibold text-lg text-slate-800 mb-2">
                    Multi Role User
                </h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Sistem mendukung banyak peran pengguna
                    seperti admin, staff, member, dan lainnya.
                </p>
            </div>

            <!-- ITEM -->
            <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-lg transition">
                <div class="text-emerald-500 text-3xl mb-4">
                    ⚡
                </div>
                <h3 class="font-semibold text-lg text-slate-800 mb-2">
                    Performa & SEO Ready
                </h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Dibangun dengan struktur rapi, cepat,
                    dan siap dikembangkan untuk kebutuhan jangka panjang.
                </p>
            </div>

        </div>

        <!-- CTA -->
        <div class="text-center mt-16">
            <a href="/services"
               class="inline-block bg-slate-900 text-white px-8 py-4 rounded-lg font-semibold hover:bg-slate-800">
                Lihat Detail Layanan
            </a>
        </div>

    </div>
</section>

@php
    use App\Models\Portfolio;

    $homePortfolios = Portfolio::where('is_published', true)
        ->latest()
        ->take(3)
        ->get();
@endphp

<!-- PORTFOLIO PREVIEW -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">

        <!-- HEADING -->
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight">
                Beberapa Proyek yang Kami Kerjakan
            </h2>
            <p class="mt-4 text-gray-600">
                Sistem yang dibangun dan digunakan langsung oleh klien kami.
            </p>
        </div>

        <!-- GRID -->
        <div class="mt-16 grid md:grid-cols-3 gap-8">

            @forelse($homePortfolios as $item)
                <a href="{{ url('/portfolio/' . $item->slug) }}"
                class="group border rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition hover:-translate-y-1 hover:shadow-xl bg-white">

                    <!-- IMAGE -->
                    @if($item->image)
                        <img
                            src="{{ asset('storage/' . $item->image) }}"
                            alt="{{ $item->title }}"
                            loading="lazy"
                            class="w-full h-56 object-cover group-hover:scale-105 transition duration-300"
                        >
                    @else
                        <div class="h-56 bg-gray-100 flex items-center justify-center text-gray-400">
                            Screenshot Sistem
                        </div>
                    @endif

                    <!-- CONTENT -->
                    <div class="p-6">
                        <h3 class="font-semibold text-lg text-slate-800 mb-2">
                            {{ $item->title }}
                        </h3>

                        @if($item->category)
                            <span class="inline-block text-xs bg-emerald-100 text-emerald-600 px-3 py-1 rounded-full mb-3">
                                {{ $item->category }}
                            </span>
                        @endif

                        <p class="text-gray-600 text-sm line-clamp-2">
                            {{ $item->description }}
                        </p>
                    </div>

                </a>
            @empty
                <div class="col-span-3 text-center text-gray-500">
                    Portofolio belum tersedia.
                </div>
            @endforelse

        </div>

        <!-- CTA -->
        <div class="text-center mt-16">
            <a href="/portfolio"
               class="inline-block bg-emerald-500 text-white px-8 py-4 rounded-lg font-semibold hover:bg-emerald-600">
                Lihat Semua Portofolio
            </a>
        </div>

    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-6xl mx-auto px-6">

        <!-- HEADING -->
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-800">
                Mengapa Memilih StudioProjectID?
            </h2>

            <p class="mt-4 text-gray-600 text-lg">
                Kami bukan sekadar membuat sistem, tetapi membantu bisnis
                membangun fondasi digital yang siap digunakan dan dikembangkan.
            </p>
        </div>

        <!-- CONTENT -->
        <div class="mt-16 grid md:grid-cols-2 gap-12 items-center">

            <!-- POINTS -->
            <ul class="space-y-6 text-gray-700 text-lg">
                <li class="flex gap-4">
                    <span class="text-emerald-500 font-bold">✓</span>
                    Sistem dirancang berdasarkan alur kerja bisnis,
                    bukan template siap pakai.
                </li>

                <li class="flex gap-4">
                    <span class="text-emerald-500 font-bold">✓</span>
                    Pengalaman membangun berbagai sistem seperti
                    sistem gym, UMKM, dan sistem internal perusahaan.
                </li>

                <li class="flex gap-4">
                    <span class="text-emerald-500 font-bold">✓</span>
                    Fleksibel terhadap kebutuhan dan anggaran,
                    dengan perencanaan yang jelas sejak awal.
                </li>

                <li class="flex gap-4">
                    <span class="text-emerald-500 font-bold">✓</span>
                    Dukungan jangka panjang untuk pengembangan,
                    penyesuaian, dan maintenance sistem.
                </li>
            </ul>

            <!-- STATEMENT CARD -->
            <div class="bg-slate-900 text-white p-10 rounded-2xl shadow-xl">
                <p class="text-xl leading-relaxed">
                    Fokus kami adalah membangun sistem yang
                    <strong>digunakan, dipahami, dan memberi dampak nyata</strong>
                    bagi operasional bisnis Anda — bukan sekadar selesai dibuat.
                </p>
            </div>

        </div>

    </div>
</section>

@php
    use App\Models\Testimonial;
    $testimonials = Testimonial::where('is_active', true)->latest()->get();
@endphp

<!-- TESTIMONIAL SLIDER -->
<section class="py-20 bg-gray-50 fade-up">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-slate-800 mb-12">
            Apa Kata Klien Kami
        </h2>

        <div class="relative overflow-hidden">

            <!-- SLIDER -->
            <div
                id="testimonialSlider"
                class="flex transition-transform duration-700 ease-in-out"
            >
                @foreach($testimonials as $t)
                    <div class="min-w-full px-4">
                        <div class="bg-white p-8 rounded-xl shadow max-w-2xl mx-auto text-center">
                            <p class="text-gray-600 mb-6 italic text-lg leading-relaxed">
                                “{{ $t->message }}”
                            </p>

                            <div class="font-semibold text-slate-800">
                                {{ $t->name }}
                            </div>

                            @if($t->company)
                                <div class="text-sm text-gray-500">
                                    {{ $t->company }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- PREV -->
            <button
                onclick="prevTestimonial()"
                class="absolute left-0 top-1/2 -translate-y-1/2 bg-black/60 text-white p-3 rounded-full hover:bg-black"
            >
                ‹
            </button>

            <!-- NEXT -->
            <button
                onclick="nextTestimonial()"
                class="absolute right-0 top-1/2 -translate-y-1/2 bg-black/60 text-white p-3 rounded-full hover:bg-black"
            >
                ›
            </button>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-28 bg-slate-900 text-white">
    <div class="max-w-5xl mx-auto px-6 text-center">

        <h2 class="text-3xl md:text-4xl font-semibold tracking-tight">
            Siap Membangun Sistem yang Tepat untuk Bisnis Anda?
        </h2>

        <p class="mt-6 text-gray-300 text-lg max-w-2xl mx-auto">
            Konsultasikan kebutuhan bisnis Anda dengan tim kami.
            Kami bantu merancang solusi sistem yang sesuai,
            terukur, dan siap dikembangkan.
        </p>

        <div class="mt-10">
            <a href="/contact"
               class="inline-flex items-center gap-2 bg-white text-slate-900 px-10 py-4 rounded-xl font-semibold hover:bg-gray-100 transition">
                Konsultasi Gratis
                <span>→</span>
            </a>
        </div>

        <p class="mt-6 text-sm text-gray-400">
            Dipercaya oleh berbagai bisnis sejak 2023 • Sistem custom • Support berkelanjutan
        </p>

    </div>
</section>

@endsection