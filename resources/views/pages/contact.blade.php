@extends('layouts.web')

@section('title', 'Kontak Kami')

@section('meta_description', 'Hubungi StudioProjectID untuk konsultasi pembuatan sistem dan website custom sesuai kebutuhan bisnis Anda.')

@section('og_title', 'Kontak StudioProjectID')
@section('og_description', 'Konsultasi gratis pembuatan sistem dan website custom.')

@section('content')

<!-- HEADER -->
<section class="bg-slate-900 text-white py-24">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold tracking-tight">
            Konsultasi Sistem & Website Custom
        </h1>
        <p class="mt-6 text-gray-300 text-lg max-w-2xl mx-auto">
            Ceritakan kebutuhan bisnis Anda.  
            Kami bantu merancang solusi sistem yang tepat, terukur, dan siap dikembangkan.
        </p>
    </div>
</section>

<!-- CONTACT -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-start">

        <!-- INFO -->
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mb-6">
                Hubungi StudioProjectID
            </h2>

            <p class="text-gray-600 text-lg leading-relaxed mb-8">
                Kami membantu bisnis membangun sistem digital yang rapi,
                efisien, dan sesuai alur kerja — mulai dari UMKM,
                gym, hingga sistem internal perusahaan.
            </p>

            <ul class="space-y-5 text-gray-700 text-base">
                <li class="flex items-start gap-3">
                    <span class="text-emerald-500 font-bold">✓</span>
                    Konsultasi gratis & tanpa komitmen
                </li>
                <li class="flex items-start gap-3">
                    <span class="text-emerald-500 font-bold">✓</span>
                    Analisis kebutuhan sebelum penawaran
                </li>
                <li class="flex items-start gap-3">
                    <span class="text-emerald-500 font-bold">✓</span>
                    Sistem disesuaikan dengan bisnis, bukan template
                </li>
            </ul>

            <div class="mt-10 space-y-3 text-gray-700">
                <p><strong>Email:</strong> studioprojectid.dev@gmail.com</p>
                <p><strong>WhatsApp:</strong> 0859-6029-6108</p>
                <p><strong>Jam Kerja:</strong> Senin – Jumat, 08.00 – 20.00</p>
            </div>
        </div>

        <!-- FORM -->
        <div class="bg-gray-50 p-10 rounded-3xl shadow-sm border">

            <h3 class="text-xl font-semibold text-slate-900 mb-6">
                Form Konsultasi Cepat
            </h3>

            <form onsubmit="kirimWhatsApp(event)" class="space-y-6">

                <div>
                    <label class="block text-sm font-medium mb-2">Nama</label>
                    <input type="text" id="nama" required
                        placeholder="Nama Anda / Perusahaan"
                        class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring focus:ring-emerald-200">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Email</label>
                    <input type="email" id="email" required
                        placeholder="email@domain.com"
                        class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring focus:ring-emerald-200">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Ceritakan Kebutuhan Anda</label>
                    <textarea id="pesan" rows="5" required
                            placeholder="Contoh: Saya ingin sistem gym untuk mengelola member, paket, absensi, dan laporan..."
                            class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring focus:ring-emerald-200"></textarea>
                </div>

                <button
                    type="submit"
                    class="w-full bg-emerald-500 text-white py-4 rounded-xl font-semibold text-lg hover:bg-emerald-600 transition">
                    Kirim & Konsultasi via WhatsApp
                </button>

                <p class="text-xs text-gray-500 text-center">
                    Pesan Anda akan langsung dikirim ke WhatsApp kami.
                </p>
            </form>

        </div>


    </div>
</section>

@endsection
