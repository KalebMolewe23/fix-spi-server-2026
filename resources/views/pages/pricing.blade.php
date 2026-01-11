@extends('layouts.web')

@section('title', 'Paket & Harga')

@section('meta_description', 'StudioProjectID menyediakan jasa pembuatan sistem dan website custom profesional untuk UMKM, gym, dan bisnis sejak 2023.')

@section('og_title', 'StudioProjectID - Paket & Harga')
@section('og_description', 'Pilih paket jasa pembuatan sistem sesuai kebutuhan bisnis Anda.')

@section('content')

@php
    use App\Models\Pricing;
    $pricings = Pricing::orderBy('is_featured', 'desc')->get();
@endphp

<!-- PRICING -->
<section class="py-28 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">

        <!-- HEADING -->
        <div class="text-center max-w-2xl mx-auto mb-20">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight">
                Paket & Estimasi Biaya
            </h2>
            <p class="mt-4 text-gray-600 text-lg">
                Setiap sistem memiliki kebutuhan yang berbeda.
                Paket berikut membantu memberikan gambaran awal
                sebelum proses konsultasi.
            </p>
        </div>

        <!-- GRID -->
        <div class="grid md:grid-cols-3 gap-10 items-stretch">

            @forelse($pricings as $pricing)

                <div
                    class="
                        relative bg-white rounded-3xl p-10 shadow-sm
                        transition transform hover:-translate-y-1 hover:shadow-xl
                        {{ $pricing->is_featured ? 'ring-2 ring-emerald-500 scale-[1.03]' : '' }}
                    "
                >

                    @if($pricing->is_featured)
                        <span class="absolute -top-4 left-1/2 -translate-x-1/2
                                     bg-emerald-500 text-white text-sm font-semibold
                                     px-4 py-1 rounded-full shadow">
                            Rekomendasi
                        </span>
                    @endif

                    <h3 class="text-xl font-semibold text-slate-800 mb-3 text-center">
                        {{ $pricing->name }}
                    </h3>

                    <p class="text-gray-600 text-center mb-8">
                        {{ $pricing->description }}
                    </p>

                    <!-- PRICE -->
                    <div class="text-center mb-10">
                        <div class="text-4xl font-bold text-slate-900">
                            {{ $pricing->price ?? 'Custom' }}
                        </div>
                        <p class="text-sm text-gray-500 mt-2">
                            Estimasi biaya awal
                        </p>
                    </div>

                    <!-- FEATURES -->
                    <ul class="space-y-4 text-gray-700 text-sm mb-10">
                        @foreach(explode('|', $pricing->features ?? '') as $feature)
                            @if(trim($feature) !== '')
                                <li class="flex gap-3">
                                    <span class="text-emerald-500 font-bold">✓</span>
                                    {{ trim($feature) }}
                                </li>
                            @endif
                        @endforeach
                    </ul>

                    <!-- CTA -->
                    <a
                        href="/contact?paket={{ urlencode($pricing->name) }}"
                        class="
                            block text-center w-full
                            bg-slate-900 text-white py-3 rounded-xl font-semibold
                            hover:bg-slate-800 transition
                        "
                    >
                        Konsultasi Paket
                    </a>

                </div>

            @empty
                <div class="col-span-3 text-center text-gray-500">
                    Paket belum tersedia.
                </div>
            @endforelse

        </div>

        <!-- FOOTNOTE -->
        <p class="mt-16 text-center text-sm text-gray-500 max-w-3xl mx-auto">
            * Harga bersifat estimasi dan dapat disesuaikan dengan kompleksitas,
            fitur, dan kebutuhan bisnis setelah proses konsultasi.
        </p>

    </div>
</section>


@endsection