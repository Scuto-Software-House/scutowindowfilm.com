<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('images/LogoSWFNew-Blue.png') }}">

    <title>Halaman Tidak Ditemukan | Scuto Window Film</title>

    @vite('resources/css/app.css')
</head>

<body class="font-sans antialiased">
    {{-- Gaya mengikuti HeroSection: foto grayscale gelap, header setinggi TopBar, tipografi Bebas Neue --}}
    <main class="relative bg-[#1E1E1E] h-svh overflow-hidden">
        <img src="{{ asset('images/road.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover" style="filter: brightness(.35) grayscale(100%);">

        <div class="relative flex flex-col h-full container">
            <header class="flex items-center h-28">
                <a href="{{ url('/') }}" class="hover:opacity-80 transition-all">
                    <img src="{{ asset('images/LogoSWFNew-Blue.png') }}" alt="Scuto Window Film" class="h-14">
                </a>
            </header>

            <div class="flex items-end pb-24 h-full">
                <div class="lg:w-[45vw]">
                    <p class="font-display text-[7rem] text-white/50 md:text-[24vh] leading-none">404</p>
                    <h1 class="font-display text-[3.5rem] text-white md:text-[10vh] leading-none">Halaman Tidak Ditemukan</h1>
                    <p class="mt-4 max-w-md text-white/80">Halaman yang Anda cari tidak ada atau sudah dipindahkan.</p>

                    <div class="flex flex-wrap items-center gap-4 mt-8">
                        <a href="{{ url('/') }}" class="primary_button">Kembali ke Beranda</a>
                        <a href="https://wa.me/6282298986916?text=Hi%20Scuto%20Window%20Film,%20Saya%20Ingin%20Bertanya%20Seputar%20Produk" target="_blank" rel="noopener" class="font-bold text-white/80 hover:text-white text-xs md:text-[1vw] uppercase tracking-wider underline-offset-4 hover:underline transition-all">
                            Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>
