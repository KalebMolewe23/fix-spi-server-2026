@extends('layouts.web')

@section('title', 'Layanan Jasa Pembuatan Sistem Custom')

@section('meta_description', 'Layanan jasa pembuatan sistem custom StudioProjectID untuk bisnis, gym, UMKM, dan sistem internal perusahaan.')

@section('content')

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">

        <!-- HEADING -->
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 tracking-tight">
                Layanan yang Kami Tawarkan
            </h2>
            <p class="mt-4 text-gray-600 text-lg">
                Solusi sistem berbasis web yang dirancang
                sesuai kebutuhan dan alur kerja bisnis Anda.
            </p>
        </div>

        <!-- SERVICES GRID -->
        <div class="mt-20 grid md:grid-cols-3 gap-10">

            <!-- CARD -->
            <div class="group bg-gray-50 p-10 rounded-3xl hover:bg-white hover:shadow-xl transition">
                <div class="text-emerald-500 text-4xl mb-6">🧩</div>
                <h3 class="text-xl font-semibold text-slate-800 mb-4">
                    Sistem Custom Berbasis Web
                </h3>
                <p class="text-gray-600 leading-relaxed">
                    Pengembangan sistem berbasis web yang dibuat khusus
                    mengikuti alur kerja bisnis, bukan template siap pakai.
                </p>

                <ul class="mt-6 space-y-2 text-gray-600 text-sm">
                    <li>✔ Analisis kebutuhan bisnis</li>
                    <li>✔ Desain sistem terstruktur</li>
                    <li>✔ Mudah dikembangkan</li>
                </ul>
            </div>

            <!-- CARD (HIGHLIGHT) -->
            <div class="group bg-slate-900 text-white p-10 rounded-3xl shadow-xl scale-[1.03]">
                <div class="text-emerald-400 text-4xl mb-6">🏋️</div>
                <h3 class="text-xl font-semibold mb-4">
                    Sistem Manajemen Gym
                </h3>
                <p class="text-gray-300 leading-relaxed">
                    Sistem gym terintegrasi untuk mengelola member,
                    paket, jadwal latihan, absensi, dan laporan operasional.
                </p>

                <ul class="mt-6 space-y-2 text-gray-300 text-sm">
                    <li>✔ Member & paket keanggotaan</li>
                    <li>✔ Jadwal & absensi</li>
                    <li>✔ Dashboard admin</li>
                </ul>
            </div>

            <!-- CARD -->
            <div class="group bg-gray-50 p-10 rounded-3xl hover:bg-white hover:shadow-xl transition">
                <div class="text-emerald-500 text-4xl mb-6">📊</div>
                <h3 class="text-xl font-semibold text-slate-800 mb-4">
                    Sistem UMKM & Bisnis Kecil
                </h3>
                <p class="text-gray-600 leading-relaxed">
                    Sistem sederhana namun fungsional untuk membantu UMKM
                    mengelola penjualan, produk, dan laporan bisnis.
                </p>

                <ul class="mt-6 space-y-2 text-gray-600 text-sm">
                    <li>✔ Penjualan & transaksi</li>
                    <li>✔ Laporan otomatis</li>
                    <li>✔ Mudah digunakan</li>
                </ul>
            </div>

        </div>

        <div class="text-center mt-16">
            <a href="/contact"
            class="inline-block bg-slate-900 text-white px-8 py-4 rounded-lg font-semibold hover:bg-slate-800">
                Konsultasi Layanan
            </a>
        </div>


    </div>
</section>


@endsection