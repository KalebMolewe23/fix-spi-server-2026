<nav class="bg-white/90 backdrop-blur border-b sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center h-16">

            <!-- LOGO -->
            <a href="/" class="flex items-center gap-3">
                <img
                    src="{{ asset('images/logo.jpeg') }}"
                    alt="StudioProjectID"
                    class="h-9 w-9 rounded-lg"
                >
                <span class="text-lg font-bold text-slate-900 tracking-tight">
                    StudioProjectID
                </span>
            </a>

            <!-- MENU DESKTOP -->
            <div class="hidden md:flex items-center gap-8">

                <a href="/"
                   class="nav-link {{ request()->is('/') ? 'nav-active' : '' }}">
                    Home
                </a>

                <a href="/services"
                   class="nav-link {{ request()->is('services') ? 'nav-active' : '' }}">
                    Services
                </a>

                <a href="/pricing"
                   class="nav-link {{ request()->is('pricing') ? 'nav-active' : '' }}">
                    Pricing
                </a>

                <a href="/portfolio"
                   class="nav-link {{ request()->is('portfolio*') ? 'nav-active' : '' }}">
                    Portfolio
                </a>

                <!-- CTA -->
                <a href="/contact"
                   class="ml-4 inline-flex items-center rounded-xl bg-emerald-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600 transition shadow-sm">
                    Konsultasi
                </a>
            </div>

            <!-- MOBILE BUTTON -->
            <button
                class="md:hidden flex items-center justify-center w-10 h-10 rounded-lg hover:bg-gray-100"
                onclick="toggleMenu()"
            >
                <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

        </div>
    </div>
</nav>

<div id="mobileMenu" class="hidden md:hidden bg-white border-t shadow-sm">

    <a href="/" class="mobile-link">Home</a>
    <a href="/services" class="mobile-link">Services</a>
    <a href="/pricing" class="mobile-link">Pricing</a>
    <a href="/portfolio" class="mobile-link">Portfolio</a>

    <div class="px-6 py-4">
        <a href="/contact"
           class="block w-full text-center bg-emerald-500 text-white py-3 rounded-xl font-semibold hover:bg-emerald-600">
            Konsultasi
        </a>
    </div>

</div>
