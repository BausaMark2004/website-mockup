<header class="border-b border-slate-800 bg-[#111827]/90 backdrop-blur sticky top-0 z-50">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex items-center justify-between h-20">

            <!-- Logo -->
            <a href="/" class="text-2xl font-black text-sky-400">
                Inzpect
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium">

                <a href="/" class="hover:text-sky-400 transition">
                    Home
                </a>

                <a href="/about" class="hover:text-sky-400 transition">
                    About
                </a>

                <a href="/services" class="hover:text-sky-400 transition">
                    Services
                </a>

                <a href="/products" class="hover:text-sky-400 transition">
                    Products
                </a>

                <a href="/careers" class="hover:text-sky-400 transition">
                    Careers
                </a>

                <a href="/blog" class="hover:text-sky-400 transition">
                    Blog
                </a>

                <a href="/contact" class="hover:text-sky-400 transition">
                    Contact
                </a>

            </nav>

            <!-- Mobile Button -->
            <button
                id="menuButton"
                class="md:hidden flex flex-col gap-1.5"
            >
                <span class="w-6 h-0.5 bg-white"></span>
                <span class="w-6 h-0.5 bg-white"></span>
                <span class="w-6 h-0.5 bg-white"></span>
            </button>

        </div>

    </div>

    <!-- Mobile Menu -->
    <div
        id="mobileMenu"
        class="hidden md:hidden border-t border-slate-800 bg-[#111827]"
    >
        <nav class="flex flex-col p-6 space-y-5 text-sm font-medium">

            <a href="/">Home</a>
            <a href="/about">About</a>
            <a href="/services">Services</a>
            <a href="/products">Products</a>
            <a href="/careers">Careers</a>
            <a href="/blog">Blog</a>
            <a href="/contact">Contact</a>

        </nav>
    </div>

</header>