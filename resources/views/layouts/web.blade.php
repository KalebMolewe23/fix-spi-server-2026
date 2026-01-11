<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'StudioProjectID')</title>

    <meta name="description" content="@yield('meta_description', 'Jasa pembuatan sistem custom')">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    @include('partials.nav')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.whatsapp')

    <!-- LIGHTBOX MODAL -->
    <div
        id="lightbox"
        class="fixed inset-0 bg-black/80 hidden items-center justify-center z-50"
        onclick="closeLightbox()"
    >
        <img
            id="lightboxImage"
            src=""
            class="max-w-[90%] max-h-[90%] rounded-lg shadow-lg"
        >
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const els = document.querySelectorAll('.fade-up');
            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show');
                    }
                });
            }, { threshold: 0.15 });

            els.forEach(el => observer.observe(el));
        });
    </script>

    <script>
        function kirimWhatsApp(e) {
            e.preventDefault();

            const nama = document.getElementById('nama').value;
            const email = document.getElementById('email').value;
            const pesan = document.getElementById('pesan').value;

            const text = `
        Halo StudioProjectID 👋

        Nama: ${nama}
        Email: ${email}

        Kebutuhan:
        ${pesan}
            `;

            const url = `https://wa.me/6285960296108?text=${encodeURIComponent(text)}`;
            window.open(url, '_blank');
        }
    </script>

</body>
</html>
